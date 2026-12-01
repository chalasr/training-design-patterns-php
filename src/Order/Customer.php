<?php

namespace Pronto\Order;

final readonly class Customer
{
    public function __construct(
        public string $name,
        public string $phone,
        public string $country = 'FR',
        public bool $isStudent = false,
    ) {
    }
}
