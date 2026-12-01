<?php

namespace Pronto\Menu;

final class PizzaBuilder
{
    private ?string $size = null;
    private string $dough = 'classique';
    private string $base = 'tomate';
    /** @var list<string> */
    private array $toppings = [];
    /** @var list<string> */
    private array $left = [];
    /** @var list<string> */
    private array $right = [];

    public function size(string $size): self
    {
        $this->size = $size;

        return $this;
    }

    public function dough(string $dough): self
    {
        $this->dough = $dough;

        return $this;
    }

    public function base(string $base): self
    {
        $this->base = $base;

        return $this;
    }

    public function topping(string ...$toppings): self
    {
        array_push($this->toppings, ...$toppings);

        return $this;
    }

    public function left(string ...$toppings): self
    {
        array_push($this->left, ...$toppings);

        return $this;
    }

    public function right(string ...$toppings): self
    {
        array_push($this->right, ...$toppings);

        return $this;
    }

    public function build(): Pizza
    {
        if (null === $this->size) {
            throw new InvalidPizza('La taille est obligatoire');
        }
        if (!isset(Menu::SIZE_PRICES[$this->size])) {
            throw new InvalidPizza("Taille inconnue : {$this->size}");
        }
        if (!in_array($this->dough, Menu::DOUGHS, true)) {
            throw new InvalidPizza("Pâte inconnue : {$this->dough}");
        }
        if (!in_array($this->base, Menu::BASES, true)) {
            throw new InvalidPizza("Base inconnue : {$this->base}");
        }
        $count = count($this->toppings) + count($this->left) + count($this->right);
        if ($count > Menu::MAX_TOPPINGS) {
            throw new InvalidPizza('Pas plus de '.Menu::MAX_TOPPINGS.' garnitures');
        }
        if ($this->left || $this->right) {
            if ('L' !== $this->size) {
                throw new InvalidPizza('Moitié-moitié en taille L uniquement');
            }
            if (!$this->left || !$this->right) {
                throw new InvalidPizza('Chaque moitié a au moins une garniture');
            }
        }

        return new Pizza('sur-mesure', Menu::SIZE_PRICES[$this->size] + $count * Menu::TOPPING_PRICE, $this->size, $this->dough, $this->base, $this->toppings, $this->left, $this->right);
    }
}
