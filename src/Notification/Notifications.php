<?php

namespace Pronto\Notification;

final class Notifications
{
    public static SmsOutbox $outbox;
    public static KitchenScreen $kitchenScreen;
    public static LoyaltyProgram $loyalty;

    public static function reset(): void
    {
        self::$outbox = new SmsOutbox();
        self::$kitchenScreen = new KitchenScreen();
        self::$loyalty = new LoyaltyProgram();
    }
}

Notifications::reset();
