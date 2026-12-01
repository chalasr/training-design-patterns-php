<?php

namespace Pronto\Menu;

final class Menu
{
    public const array SIZE_PRICES = ['S' => 800, 'M' => 1000, 'L' => 1300];
    public const int TOPPING_PRICE = 150;
    public const int MAX_TOPPINGS = 6;
    public const array DOUGHS = ['classique', 'fine', 'complete'];
    public const array BASES = ['tomate', 'creme'];

    public static function pizza(string $name): Pizza
    {
        return match ($name) {
            'margherita' => new Pizza('margherita', 900, toppings: ['mozzarella', 'basilic']),
            'reine' => new Pizza('reine', 1100, toppings: ['mozzarella', 'jambon', 'champignons']),
            'quatre-fromages' => new Pizza('quatre-fromages', 1250, base: 'creme', toppings: ['mozzarella', 'gorgonzola', 'chevre', 'parmesan']),
            'calzone' => new Pizza('calzone', 1200, toppings: ['mozzarella', 'jambon', 'oeuf']),
            default => throw new \InvalidArgumentException("Pizza inconnue : $name"),
        };
    }
}
