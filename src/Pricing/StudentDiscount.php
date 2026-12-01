<?php

namespace Pronto\Pricing;

use Pronto\Order\Order;

final readonly class StudentDiscount implements Promotion
{
    public function __construct(
        private int $percent,
    ) {
    }

    public function discount(Order $order): int
    {
        if (!$order->customer->isStudent) {
            throw new PromotionRefused('Code réservé aux étudiants');
        }

        return intdiv($order->subtotal() * $this->percent, 100);
    }
}
