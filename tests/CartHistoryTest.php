<?php

namespace Pronto\Tests;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Pronto\Cart;
use Pronto\Undo\AddPizza;
use Pronto\Undo\ApplyCoupon;
use Pronto\Undo\CartHistory;
use Pronto\Undo\RemovePizza;

#[Group('tp7')]
final class CartHistoryTest extends TestCase
{
    public function testAddingAPizzaCanBeUndone(): void
    {
        $cart = new Cart();
        $history = new CartHistory();
        $history->run(new AddPizza($cart, 'reine', 2));

        $history->undo();

        $this->assertSame([], $cart->lines);
    }

    public function testUndoingAnAdditionKeepsThePizzasAddedBefore(): void
    {
        $cart = new Cart();
        $history = new CartHistory();
        $history->run(new AddPizza($cart, 'reine', 1));
        $history->run(new AddPizza($cart, 'reine', 2));

        $history->undo();

        $this->assertSame(1, $cart->quantityOf('reine'));
    }

    public function testARemovedPizzaComesBackWithItsQuantityOnUndo(): void
    {
        $cart = new Cart();
        $history = new CartHistory();
        $history->run(new AddPizza($cart, 'reine', 3));
        $history->run(new RemovePizza($cart, 'reine'));

        $history->undo();

        $this->assertSame(3, $cart->quantityOf('reine'));
    }

    public function testUndoingACouponRestoresThePreviousOne(): void
    {
        $cart = new Cart();
        $history = new CartHistory();
        $history->run(new ApplyCoupon($cart, 'ETUDIANT'));
        $history->run(new ApplyCoupon($cart, '3POUR2'));

        $history->undo();

        $this->assertSame('ETUDIANT', $cart->promoCode);

        $history->undo();

        $this->assertNull($cart->promoCode);
    }

    public function testAnUndoneActionCanBeRedone(): void
    {
        $cart = new Cart();
        $history = new CartHistory();
        $history->run(new AddPizza($cart, 'reine', 2));
        $history->undo();

        $history->redo();

        $this->assertSame(2, $cart->quantityOf('reine'));
    }

    public function testANewActionClearsTheRedoHistory(): void
    {
        $cart = new Cart();
        $history = new CartHistory();
        $history->run(new AddPizza($cart, 'reine'));
        $history->undo();
        $history->run(new AddPizza($cart, 'margherita'));

        $history->redo();

        $this->assertSame(0, $cart->quantityOf('reine'));
        $this->assertSame(1, $cart->quantityOf('margherita'));
    }

    public function testUndoingOrRedoingWithNothingToDoDoesNothing(): void
    {
        $cart = new Cart();
        $history = new CartHistory();

        $history->undo();
        $history->redo();

        $this->assertSame([], $cart->lines);
    }
}
