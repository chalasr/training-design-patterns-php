<?php

namespace Pronto\Country;

interface SmsGateway
{
    public function send(string $phone, string $message): void;
}
