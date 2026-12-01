<?php

namespace Pronto\Order;

use Pronto\Menu\Pizza;

final class OrderLine
{
    public function __construct(
        public readonly Pizza $pizza,
        public int $quantity,
    ) {
    }

    public function total(): int
    {
        return $this->pizza->price * $this->quantity;
    }
}
