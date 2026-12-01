<?php

namespace Pronto\Notification;

/**
 * Simule les passerelles SMS : on garde les messages au lieu de les envoyer.
 */
final class SmsOutbox
{
    /** @var list<SentSms> */
    public array $sent = [];
}
