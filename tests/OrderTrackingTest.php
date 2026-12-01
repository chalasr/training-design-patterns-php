<?php

namespace Pronto\Tests;

use PHPUnit\Framework\Attributes\Group;
use Pronto\Order\Customer;
use Pronto\Order\Order;
use Pronto\OrderService;
use Pronto\Tracking\OrderStatusChanged;
use Pronto\Tracking\Publisher;
use Psr\Log\AbstractLogger;

final class OrderTrackingTest extends PizzeriaTestCase
{
    private const string NOON = '2026-12-03 12:00';

    #[Group('tp5')]
    public function testEverySubscriberIsNotifiedInSubscriptionOrder(): void
    {
        $received = [];
        $publisher = new Publisher();
        $publisher->subscribe(function (OrderStatusChanged $event) use (&$received) {
            $received[] = 'sms';
        });
        $publisher->subscribe(function (OrderStatusChanged $event) use (&$received) {
            $received[] = 'cuisine';
        });

        $publisher->notify($this->anEvent());

        $this->assertSame(['sms', 'cuisine'], $received);
    }

    #[Group('tp5')]
    public function testTheServiceNoLongerKnowsWhoIsInterested(): void
    {
        $source = file_get_contents((new \ReflectionClass(OrderService::class))->getFileName());

        $this->assertStringNotContainsString('Notifications', $source, 'OrderService ne doit plus prévenir lui-même la cuisine ni la fidélité');
        $this->assertStringNotContainsString('CountryKits', $source, 'OrderService ne doit plus envoyer lui-même les SMS');
    }

    #[Group('tp5')]
    public function testTheServiceAnnouncesEveryChangeToThePublisher(): void
    {
        $order = $this->receiveOrder('phone', "Bob;+33698765432;FR\n1 calzone", new \DateTimeImmutable(self::NOON));
        $statuses = [];
        self::getContainer()->get(Publisher::class)->subscribe(function (OrderStatusChanged $event) use (&$statuses) {
            $statuses[] = $event->order->status->value;
        });

        $this->advance($order->number);
        $this->advance($order->number);

        $this->assertSame(['au four', 'en livraison'], $statuses);
    }

    #[Group('tp5')]
    public function testCouriersAreCalledWhenAnOrderLeavesTheOven(): void
    {
        $order = $this->receiveOrder('phone', "Bob;+33698765432;FR\n1 calzone", new \DateTimeImmutable(self::NOON));
        $this->advance($order->number);
        $this->assertSame([], $this->courierBoard()->lines);

        $this->advance($order->number);

        $this->assertSame(["#{$order->number} à livrer : Bob"], $this->courierBoard()->lines);
    }

    #[Group('tp5-bonus')]
    public function testAFailingSubscriberDoesNotBlockTheOthers(): void
    {
        $logger = new class extends AbstractLogger {
            /** @var list<string> */
            public array $messages = [];

            public function log($level, \Stringable|string $message, array $context = []): void
            {
                $this->messages[] = (string) $message;
            }
        };
        $received = 0;
        $publisher = new Publisher($logger);
        $publisher->subscribe(function (OrderStatusChanged $event) {
            throw new \RuntimeException('passerelle injoignable');
        });
        $publisher->subscribe(function (OrderStatusChanged $event) use (&$received) {
            ++$received;
        });

        $publisher->notify($this->anEvent());

        $this->assertSame(1, $received);
        $this->assertStringContainsString('passerelle injoignable', implode("\n", $logger->messages));
    }

    private function anEvent(): OrderStatusChanged
    {
        return new OrderStatusChanged(new Order(new Customer('Alice', '+33612345678'), 'web', new \DateTimeImmutable(self::NOON), []));
    }
}
