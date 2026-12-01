<?php

namespace Pronto\Order;

final class Order
{
    public OrderStatus $status = OrderStatus::Placed;
    public ?int $number = null;

    /**
     * @param list<OrderLine> $lines
     */
    public function __construct(
        public readonly Customer $customer,
        public readonly string $channel,
        public readonly \DateTimeImmutable $placedAt,
        public readonly array $lines,
        public readonly ?string $promoCode = null,
    ) {
    }

    public function subtotal(): int
    {
        return array_sum(array_map(static fn (OrderLine $line) => $line->total(), $this->lines));
    }

    public function pizzaCount(): int
    {
        return array_sum(array_map(static fn (OrderLine $line) => $line->quantity, $this->lines));
    }
}
