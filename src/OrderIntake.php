<?php

namespace Pronto;

use Pronto\Country\CountryKits;
use Pronto\Country\UnservedCountry;
use Pronto\Intake\OrderReader;
use Pronto\Order\Order;

abstract class OrderIntake
{
    public function __construct(
        private readonly OrderService $service,
    ) {
    }

    abstract public function channel(): string;

    abstract protected function createReader(): OrderReader;

    public function receive(mixed $payload, \DateTimeImmutable $now): Order
    {
        $received = $this->createReader()->read($payload);
        $customer = $received->customer;

        if (!$received->lines) {
            throw new InvalidOrder('Une commande contient au moins une pizza');
        }
        try {
            $kit = CountryKits::for($customer->country);
        } catch (UnservedCountry $e) {
            throw new InvalidOrder($e->getMessage(), previous: $e);
        }
        if (!$kit->createPhoneValidator()->isValid($customer->phone)) {
            throw new InvalidOrder("Numéro invalide : {$customer->phone}");
        }

        return $this->service->place(new Order($customer, $this->channel(), $now, $received->lines, $received->promoCode));
    }
}
