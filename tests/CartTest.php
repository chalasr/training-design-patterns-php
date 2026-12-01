<?php

namespace Pronto\Tests;

use PHPUnit\Framework\Attributes\Group;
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

    #[Group('prototype')]
    public function testACopiedCartStartsWithTheSameContent(): void
    {
        $usual = new Cart();
        $usual->add('reine', 2);
        $usual->applyCoupon('ETUDIANT');

        $cart = clone $usual;

        $this->assertSame(2, $cart->quantityOf('reine'));
        $this->assertSame('ETUDIANT', $cart->promoCode);
    }

    #[Group('prototype')]
    public function testChangingACopiedCartDoesNotChangeTheOriginal(): void
    {
        $usual = new Cart();
        $usual->add('reine', 2);
        $usual->applyCoupon('ETUDIANT');

        $cart = clone $usual;
        $cart->add('margherita');
        $cart->applyCoupon('3POUR2');
        $cart->add('reine');

        $this->assertSame(0, $usual->quantityOf('margherita'), 'la margherita');
        $this->assertSame('ETUDIANT', $usual->promoCode, 'le code promo');
        $this->assertSame(2, $usual->quantityOf('reine'), 'la quantité de reines');
        $this->assertNotSame($usual->lines[0], $cart->lines[0], 'chaque panier doit avoir ses propres lignes');
    }
}
