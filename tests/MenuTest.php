<?php

namespace Pronto\Tests;

use PHPUnit\Framework\TestCase;
use Pronto\Menu\Menu;

final class MenuTest extends TestCase
{
    public function testACustomPizzaCostsItsSizePlusItsToppings(): void
    {
        $this->assertSame(1600, Menu::customPizza('L', 'fine', 'tomate', ['jambon', 'olives'])->price);
    }

    public function testACustomPizzaHasAtMostSixToppings(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        Menu::customPizza('M', toppings: ['a', 'b', 'c', 'd', 'e', 'f', 'g']);
    }

    public function testHalfAndHalfIsOnlyForLargePizzas(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        Menu::customPizza('M', leftToppings: ['jambon'], rightToppings: ['chevre']);
    }
}
