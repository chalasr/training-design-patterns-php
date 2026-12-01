<?php

namespace Pronto\Pricing;

use Pronto\Order\Order;

final readonly class TuesdayDeal implements Promotion
{
    private const string TUESDAY = '2';

    public function __construct(
        private int $perPizza,
    ) {
    }

    public function discount(Order $order): int
    {
        if (self::TUESDAY !== $order->placedAt->format('N')) {
            return 0;
        }

        return min($order->pizzaCount() * $this->perPizza, $order->subtotal());
    }
}
