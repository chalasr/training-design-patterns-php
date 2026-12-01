<?php

namespace Pronto\Intake;

use Pronto\Menu\Menu;
use Pronto\Menu\PizzaBuilder;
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
                $pizza = (new PizzaBuilder())
                    ->size($custom['size'])
                    ->dough($custom['dough'] ?? 'classique')
                    ->base($custom['base'] ?? 'tomate')
                    ->topping(...($custom['toppings'] ?? []))
                    ->left(...($custom['left'] ?? []))
                    ->right(...($custom['right'] ?? []))
                    ->build();
            } else {
                $pizza = Menu::pizza($item['pizza']);
            }
            $lines[] = new OrderLine($pizza, $item['quantity'] ?? 1);
        }
        $promoCode = $payload['promo_code'] ?? null;

        return new ReceivedOrder($customer, $lines, $promoCode);
    }
}
