<?php

namespace Pronto\Intake;

use Pronto\Menu\Menu;
use Pronto\Order\Customer;
use Pronto\Order\OrderLine;

final class WebReader implements OrderReader
{
    public function read(mixed $payload): ReceivedOrder
    {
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

        return new ReceivedOrder($customer, $lines, $promoCode);
    }
}
