<?php

namespace Pronto\Tracking;

use Psr\Log\LoggerInterface;
use Psr\Log\NullLogger;

final class Publisher
{
    /** @var list<callable(OrderStatusChanged): void> */
    private array $subscribers = [];

    public function __construct(
        private readonly LoggerInterface $logger = new NullLogger(),
    ) {
    }

    public function subscribe(callable $subscriber): void
    {
        $this->subscribers[] = $subscriber;
    }

    public function notify(OrderStatusChanged $event): void
    {
        foreach ($this->subscribers as $subscriber) {
            try {
                $subscriber($event);
            } catch (\Throwable $e) {
                $this->logger->error("Un abonné a échoué sur la commande n° {$event->order->number} : {$e->getMessage()}", ['exception' => $e]);
            }
        }
    }
}
