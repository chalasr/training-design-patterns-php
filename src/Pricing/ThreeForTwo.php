<?php

namespace Pronto\Pricing;

use Pronto\Order\Order;

final readonly class ThreeForTwo implements Promotion
{
    public function discount(Order $order): int
    {
        $prices = [];
        foreach ($order->lines as $line) {
            for ($i = 0; $i < $line->quantity; ++$i) {
                $prices[] = $line->pizza->price;
            }
        }
        sort($prices);

        return array_sum(array_slice($prices, 0, intdiv(count($prices), 3)));
    }
}
