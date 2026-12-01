<?php

namespace Pronto\Tests;

use Pronto\Invoice;
use Pronto\Notification\CourierBoard;
use Pronto\Notification\KitchenScreen;
use Pronto\Notification\LoyaltyProgram;
use Pronto\Notification\Notifications;
use Pronto\Notification\SmsOutbox;
use Pronto\Order\Order;
use Pronto\OrderReception;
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
        Notifications::reset();
    }

    protected function receiveOrder(string $channel, mixed $payload, \DateTimeImmutable $now): Order
    {
        return self::getContainer()->get(OrderReception::class)->receive($channel, $payload, $now);
    }

    protected function advance(int $number): Order
    {
        return self::getContainer()->get(OrderService::class)->advance($number);
    }

    protected function orders(): OrderRepository
    {
        return self::getContainer()->get(OrderRepository::class);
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

    protected function courierBoard(): CourierBoard
    {
        return Notifications::$courierBoard;
    }
}
