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

    public static function sendSms(string $phone, string $message, string $country): void
    {
        if ('FR' === $country) {
            if (!str_starts_with($phone, '+33')) {
                throw new \InvalidArgumentException("Numéro français invalide : $phone");
            }
            self::$outbox->sent[] = new SentSms('SmsFrance', $phone, $message);
        } elseif ('BE' === $country) {
            if (!str_starts_with($phone, '+32')) {
                throw new \InvalidArgumentException("Numéro belge invalide : $phone");
            }
            self::$outbox->sent[] = new SentSms('BelSms', $phone, $message);
        } else {
            throw new \InvalidArgumentException("Pays non desservi : $country");
        }
    }
}

Notifications::reset();
