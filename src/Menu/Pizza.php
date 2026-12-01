<?php

namespace Pronto\Menu;

final readonly class Pizza
{
    /**
     * @param list<string> $toppings
     * @param list<string> $leftToppings
     * @param list<string> $rightToppings
     */
    public function __construct(
        public string $name,
        public int $price,
        public string $size = 'M',
        public string $dough = 'classique',
        public string $base = 'tomate',
        public array $toppings = [],
        public array $leftToppings = [],
        public array $rightToppings = [],
    ) {
    }
}
