<?php

namespace Katas\Singleton;

/**
 * Kata du TP 1 : faire de cette classe un Singleton.
 */
class AppConfig
{
    private static ?self $instance = null;

    public string $currency = 'EUR';
    public string $timezone = 'Europe/Paris';

    private function __construct()
    {
    }

    private function __clone()
    {
    }

    public static function instance(): self
    {
        return self::$instance ??= new self();
    }

    /**
     * Ajoutée pour les tests : le symptôme d'un état global.
     */
    public static function resetInstance(): void
    {
        self::$instance = null;
    }
}
