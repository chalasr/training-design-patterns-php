<?php

namespace Katas\Singleton;

/**
 * Kata du TP 1 : faire de cette classe un Singleton.
 */
class AppConfig
{
    public string $currency = 'EUR';
    public string $timezone = 'Europe/Paris';

    public static function instance(): self
    {
        throw new \LogicException('À écrire');
    }
}
