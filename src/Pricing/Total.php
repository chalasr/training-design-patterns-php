<?php

namespace Pronto\Pricing;

final readonly class Total
{
    public function __construct(
        public int $subtotal,
        public int $discount,
        public int $deliveryFee,
    ) {
    }

    public function amount(): int
    {
        return $this->subtotal - $this->discount + $this->deliveryFee;
    }
}
