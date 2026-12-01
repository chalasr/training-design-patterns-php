<?php

namespace Pronto\Tests;

use Pronto\Menu\Menu;
use Pronto\Order\Customer;
use Pronto\Order\Order;
use Pronto\Order\OrderLine;

final class OrderBuilder
{
    private bool $isStudent = false;
    /** @var list<OrderLine> */
    private array $lines = [];
    private ?string $promoCode = null;
    private string $placedAt = '2026-12-03 12:00';

    public static function anOrder(): self
    {
        return new self();
    }

    public function withPizza(string $name, int $quantity = 1): self
    {
        $this->lines[] = new OrderLine(Menu::pizza($name), $quantity);

        return $this;
    }

    public function withPromoCode(string $code): self
    {
        $this->promoCode = $code;

        return $this;
    }

    public function forAStudent(): self
    {
        $this->isStudent = true;

        return $this;
    }

    public function placedAt(string $when): self
    {
        $this->placedAt = $when;

        return $this;
    }

    public function build(): Order
    {
        return new Order(new Customer('Alice', '+33612345678', isStudent: $this->isStudent), 'web', new \DateTimeImmutable($this->placedAt), $this->lines, $this->promoCode);
    }
}
