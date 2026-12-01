<?php

namespace Pronto;

use Pronto\Menu\Menu;
use Pronto\Order\OrderLine;

final class Cart
{
    /** @var list<OrderLine> */
    public array $lines = [];
    public ?string $promoCode = null;

    public function __clone()
    {
        $this->lines = array_map(static fn (OrderLine $line) => clone $line, $this->lines);
    }

    public function add(string $pizzaName, int $quantity = 1): void
    {
        foreach ($this->lines as $line) {
            if ($line->pizza->name === $pizzaName) {
                $line->quantity += $quantity;

                return;
            }
        }
        $this->lines[] = new OrderLine(Menu::pizza($pizzaName), $quantity);
    }

    public function remove(string $pizzaName): void
    {
        foreach ($this->lines as $i => $line) {
            if ($line->pizza->name === $pizzaName) {
                array_splice($this->lines, $i, 1);

                return;
            }
        }
        throw new NotInCart($pizzaName);
    }

    public function withdraw(string $pizzaName, int $quantity): void
    {
        foreach ($this->lines as $i => $line) {
            if ($line->pizza->name === $pizzaName) {
                $line->quantity -= $quantity;
                if ($line->quantity <= 0) {
                    array_splice($this->lines, $i, 1);
                }

                return;
            }
        }
        throw new NotInCart($pizzaName);
    }

    public function applyCoupon(?string $code): void
    {
        $this->promoCode = $code;
    }

    public function quantityOf(string $pizzaName): int
    {
        $quantity = 0;
        foreach ($this->lines as $line) {
            if ($line->pizza->name === $pizzaName) {
                $quantity += $line->quantity;
            }
        }

        return $quantity;
    }
}
