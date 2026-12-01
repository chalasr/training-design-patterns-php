<?php

namespace Pronto\Undo;

use Pronto\Cart;

final class ApplyCoupon implements CartCommand
{
    private ?string $previousCode = null;

    public function __construct(
        private readonly Cart $cart,
        private readonly string $code,
    ) {
    }

    public function execute(): void
    {
        $this->previousCode = $this->cart->promoCode;
        $this->cart->applyCoupon($this->code);
    }

    public function undo(): void
    {
        $this->cart->applyCoupon($this->previousCode);
    }
}
