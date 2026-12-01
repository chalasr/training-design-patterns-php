<?php

namespace Pronto;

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
        if ('FR' === $customer->country) {
            if (!preg_match('/^\+33[1-9]\d{8}$/', $customer->phone)) {
                throw new InvalidOrder("Numéro français invalide : {$customer->phone}");
            }
        } elseif ('BE' === $customer->country) {
            if (!preg_match('/^\+32\d{8,9}$/', $customer->phone)) {
                throw new InvalidOrder("Numéro belge invalide : {$customer->phone}");
            }
        } else {
            throw new InvalidOrder("Pays non desservi : {$customer->country}");
        }

        return $this->service->place(new Order($customer, $this->channel(), $now, $received->lines, $received->promoCode));
    }
}
