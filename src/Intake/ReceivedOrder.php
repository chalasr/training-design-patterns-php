<?php

namespace Pronto\Intake;

use Pronto\Order\Customer;
use Pronto\Order\OrderLine;

final readonly class ReceivedOrder
{
    /**
     * @param list<OrderLine> $lines
     */
    public function __construct(
        public Customer $customer,
        public array $lines,
        public ?string $promoCode = null,
    ) {
    }
}
