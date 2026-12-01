<?php

namespace Pronto\Undo;

use Pronto\Cart;

final class AddPizza implements CartCommand
{
    public function __construct(
        private readonly Cart $cart,
        private readonly string $pizzaName,
        private readonly int $quantity = 1,
    ) {
    }

    public function execute(): void
    {
        $this->cart->add($this->pizzaName, $this->quantity);
    }

    public function undo(): void
    {
        $this->cart->withdraw($this->pizzaName, $this->quantity);
    }
}
