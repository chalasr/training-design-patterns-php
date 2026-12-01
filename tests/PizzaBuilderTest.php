<?php

namespace Pronto\Tests;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Pronto\Menu\InvalidPizza;
use Pronto\Menu\Menu;
use Pronto\Menu\PizzaBuilder;

#[Group('tp4')]
final class PizzaBuilderTest extends TestCase
{
    public function testACustomPizzaCostsItsSizePlusItsToppings(): void
    {
        $pizza = (new PizzaBuilder())->size('L')->dough('fine')->topping('jambon', 'olives')->build();

        $this->assertSame(1600, $pizza->price);
        $this->assertSame('fine', $pizza->dough);
        $this->assertSame(['jambon', 'olives'], $pizza->toppings);
    }

    public function testASizeIsRequired(): void
    {
        $this->expectException(InvalidPizza::class);

        (new PizzaBuilder())->topping('jambon')->build();
    }

    public function testAnUnknownBaseIsRefused(): void
    {
        $this->expectException(InvalidPizza::class);

        (new PizzaBuilder())->size('M')->base('barbecue')->build();
    }

    public function testACustomPizzaHasAtMostSixToppings(): void
    {
        $this->expectException(InvalidPizza::class);

        (new PizzaBuilder())->size('M')->topping('a', 'b', 'c', 'd', 'e')->left('f')->right('g')->build();
    }

    public function testHalfAndHalfIsOnlyForLargePizzas(): void
    {
        $this->expectException(InvalidPizza::class);

        (new PizzaBuilder())->size('M')->left('jambon')->right('chevre')->build();
    }

    public function testEachHalfHasAtLeastOneTopping(): void
    {
        $this->expectException(InvalidPizza::class);

        (new PizzaBuilder())->size('L')->left('jambon')->build();
    }

    public function testAHalfAndHalfPizzaCountsTheToppingsOfBothHalves(): void
    {
        $pizza = (new PizzaBuilder())->size('L')->left('jambon', 'olives')->right('chevre')->build();

        $this->assertSame(1750, $pizza->price);
        $this->assertSame(['jambon', 'olives'], $pizza->leftToppings);
        $this->assertSame(['chevre'], $pizza->rightToppings);
    }

    public function testTheBuilderReplacesTheOldFunction(): void
    {
        $this->assertFalse(method_exists(Menu::class, 'customPizza'), 'Menu::customPizza() doit disparaître, remplacée par le builder');
    }
}
