<?php

namespace Pronto\Notification;

final readonly class SentSms
{
    public function __construct(
        public string $provider,
        public string $phone,
        public string $message,
    ) {
    }
}
