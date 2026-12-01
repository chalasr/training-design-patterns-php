<?php

namespace Pronto\Pricing;

use Pronto\Order\Order;

final readonly class HappyHour implements Promotion
{
    public function __construct(
        private int $percent,
        private int $hour,
    ) {
    }

    public function discount(Order $order): int
    {
        if ($this->hour !== (int) $order->placedAt->format('G')) {
            return 0;
        }

        return intdiv($order->subtotal() * $this->percent, 100);
    }
}
