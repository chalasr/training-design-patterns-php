<?php

namespace Pronto;

use Pronto\Menu\Menu;
use Pronto\Order\Customer;
use Pronto\Order\Order;
use Pronto\Order\OrderLine;

final class OrderIntake
{
    private const array PARTNER_SKUS = [
        'PZ-MARG' => 'margherita',
        'PZ-REINE' => 'reine',
        'PZ-4FROM' => 'quatre-fromages',
        'PZ-CALZ' => 'calzone',
    ];

    private OrderService $service;

    public function __construct()
    {
        $this->service = new OrderService();
    }

    public function receive(string $channel, mixed $payload, \DateTimeImmutable $now): Order
    {
        if ('web' === $channel) {
            $customer = new Customer(
                $payload['customer']['name'],
                $payload['customer']['phone'],
                $payload['customer']['country'] ?? 'FR',
                $payload['customer']['is_student'] ?? false,
            );
            $lines = [];
            foreach ($payload['items'] as $item) {
                if (isset($item['custom'])) {
                    $custom = $item['custom'];
                    $pizza = Menu::customPizza(
                        $custom['size'],
                        $custom['dough'] ?? 'classique',
                        $custom['base'] ?? 'tomate',
                        $custom['toppings'] ?? [],
                        $custom['left'] ?? [],
                        $custom['right'] ?? [],
                    );
                } else {
                    $pizza = Menu::pizza($item['pizza']);
                }
                $lines[] = new OrderLine($pizza, $item['quantity'] ?? 1);
            }
            $promoCode = $payload['promo_code'] ?? null;
        } elseif ('phone' === $channel) {
            // Saisie de l'employé : "Alice;+33612345678;FR" puis une ligne par pizza, "2 reine"
            $rows = array_map('trim', explode("\n", trim($payload)));
            [$name, $phone, $country] = explode(';', array_shift($rows));
            $customer = new Customer($name, $phone, $country);
            $lines = [];
            foreach ($rows as $row) {
                [$quantity, $pizzaName] = explode(' ', $row, 2);
                $lines[] = new OrderLine(Menu::pizza($pizzaName), (int) $quantity);
            }
            $promoCode = null;
        } elseif ('partner' === $channel) {
            $customer = new Customer(
                $payload['client']['full_name'],
                $payload['client']['phone_number'],
                $payload['client']['country_code'],
            );
            $lines = [];
            foreach ($payload['order_lines'] as $line) {
                if (!isset(self::PARTNER_SKUS[$line['sku']])) {
                    throw new InvalidOrder("Référence partenaire inconnue : {$line['sku']}");
                }
                $lines[] = new OrderLine(Menu::pizza(self::PARTNER_SKUS[$line['sku']]), $line['qty']);
            }
            $promoCode = $payload['voucher'] ?? null;
        } else {
            throw new InvalidOrder("Canal inconnu : $channel");
        }

        if (!$lines) {
            throw new InvalidOrder('Une commande contient au moins une pizza');
        }
        if ('FR' === $customer->country) {
            if (!preg_match('/^\+33[1-9]\d{8}$/', $customer->phone)) {
                throw new InvalidOrder("Numéro français invalide : {$customer->phone}");
            }
        } elseif ('BE' === $customer->country) {
            if (!preg_match('/^\+32\d{8,9}$/', $customer->phone)) {
                throw new InvalidOrder("Numéro belge invalide : {$customer->phone}");
            }
        } else {
            throw new InvalidOrder("Pays non desservi : {$customer->country}");
        }

        return $this->service->place(new Order($customer, $channel, $now, $lines, $promoCode));
    }
}
