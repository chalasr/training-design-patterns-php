<?php

namespace Pronto\Country;

use Pronto\Notification\Notifications;
use Pronto\Notification\SentSms;

final class LuxSmsGateway implements SmsGateway
{
    public function send(string $phone, string $message): void
    {
        Notifications::$outbox->sent[] = new SentSms('LuxSms', $phone, $message);
    }
}
