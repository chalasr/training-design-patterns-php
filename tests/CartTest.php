<?php

namespace Pronto\Tests;

use PHPUnit\Framework\TestCase;
use Pronto\Cart;
use Pronto\NotInCart;

final class CartTest extends TestCase
{
    public function testAddingTheSamePizzaTwiceIncreasesItsQuantity(): void
    {
        $cart = new Cart();
        $cart->add('reine');
        $cart->add('reine', 2);

        $this->assertSame(3, $cart->quantityOf('reine'));
        $this->assertCount(1, $cart->lines);
    }

    public function testAPizzaCanBeRemoved(): void
    {
        $cart = new Cart();
        $cart->add('reine');
        $cart->remove('reine');

        $this->assertSame([], $cart->lines);
    }

    public function testRemovingAPizzaThatIsNotInTheCartFails(): void
    {
        $this->expectException(NotInCart::class);

        (new Cart())->remove('reine');
    }

    public function testACouponCanBeApplied(): void
    {
        $cart = new Cart();
        $cart->applyCoupon('ETUDIANT');

        $this->assertSame('ETUDIANT', $cart->promoCode);
    }
}
