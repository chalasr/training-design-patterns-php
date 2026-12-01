<?php

namespace Pronto\Tests;

use Pronto\Database;
use Pronto\Invoice;
use Pronto\Notification\KitchenScreen;
use Pronto\Notification\LoyaltyProgram;
use Pronto\Notification\Notifications;
use Pronto\Notification\SmsOutbox;
use Pronto\Order\Order;
use Pronto\OrderIntake;
use Pronto\OrderRepository;
use Pronto\OrderService;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

/**
 * Les points d'entrée de l'application, tels que les tests les utilisent.
 */
abstract class PizzeriaTestCase extends KernelTestCase
{
    protected function setUp(): void
    {
        self::bootKernel();
        Database::resetInstance();
        Notifications::reset();
    }

    protected function receiveOrder(string $channel, mixed $payload, \DateTimeImmutable $now): Order
    {
        return (new OrderIntake())->receive($channel, $payload, $now);
    }

    protected function advance(int $number): Order
    {
        return (new OrderService())->advance($number);
    }

    protected function orders(): OrderRepository
    {
        return new OrderRepository();
    }

    protected function invoice(Order $order): string
    {
        return Invoice::render($order);
    }

    protected function outbox(): SmsOutbox
    {
        return Notifications::$outbox;
    }

    protected function kitchenScreen(): KitchenScreen
    {
        return Notifications::$kitchenScreen;
    }

    protected function loyalty(): LoyaltyProgram
    {
        return Notifications::$loyalty;
    }
}
