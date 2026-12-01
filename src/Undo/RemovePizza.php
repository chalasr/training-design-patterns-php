<?php

namespace Pronto\Undo;

use Pronto\Cart;

final class RemovePizza implements CartCommand
{
    private int $removedQuantity = 0;

    public function __construct(
        private readonly Cart $cart,
        private readonly string $pizzaName,
    ) {
    }

    public function execute(): void
    {
        $this->removedQuantity = $this->cart->quantityOf($this->pizzaName);
        $this->cart->remove($this->pizzaName);
    }

    public function undo(): void
    {
        $this->cart->add($this->pizzaName, $this->removedQuantity);
    }
}
