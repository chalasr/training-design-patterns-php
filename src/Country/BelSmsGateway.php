<?php

namespace Pronto\Country;

use Pronto\Notification\Notifications;
use Pronto\Notification\SentSms;

final class BelSmsGateway implements SmsGateway
{
    public function send(string $phone, string $message): void
    {
        Notifications::$outbox->sent[] = new SentSms('BelSms', $phone, $message);
    }
}
