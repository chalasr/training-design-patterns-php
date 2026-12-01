<?php

namespace Pronto\Menu;

final class Menu
{
    public const array SIZE_PRICES = ['S' => 800, 'M' => 1000, 'L' => 1300];
    public const int TOPPING_PRICE = 150;
    public const int MAX_TOPPINGS = 6;
    public const array DOUGHS = ['classique', 'fine', 'complete'];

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

    /**
     * @param list<string> $toppings
     * @param list<string> $leftToppings
     * @param list<string> $rightToppings
     */
    public static function customPizza(
        string $size,
        string $dough = 'classique',
        string $base = 'tomate',
        array $toppings = [],
        array $leftToppings = [],
        array $rightToppings = [],
    ): Pizza {
        if (!isset(self::SIZE_PRICES[$size])) {
            throw new \InvalidArgumentException("Taille inconnue : $size");
        }
        if (!in_array($dough, self::DOUGHS, true)) {
            throw new \InvalidArgumentException("Pâte inconnue : $dough");
        }
        $count = count($toppings) + count($leftToppings) + count($rightToppings);
        if ($count > self::MAX_TOPPINGS) {
            throw new \InvalidArgumentException('Pas plus de 6 garnitures');
        }
        if (($leftToppings || $rightToppings) && 'L' !== $size) {
            throw new \InvalidArgumentException('Moitié-moitié en taille L uniquement');
        }

        return new Pizza('sur-mesure', self::SIZE_PRICES[$size] + $count * self::TOPPING_PRICE, $size, $dough, $base, $toppings, $leftToppings, $rightToppings);
    }
}
