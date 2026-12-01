<?php

namespace Pronto\Tests;

use Pronto\InvalidOrder;
use Pronto\Order\OrderStatus;

/**
 * Le filet de sécurité : ce fichier ne change à aucune étape.
 */
final class OrderJourneyTest extends PizzeriaTestCase
{
    private const string NOON = '2026-12-02 12:00';

    public function testAWebOrderGoesFromPlacedToDelivered(): void
    {
        $order = $this->receiveOrder('web', [
            'customer' => ['name' => 'Alice', 'phone' => '+33612345678'],
            'items' => [['pizza' => 'reine', 'quantity' => 2], ['pizza' => 'margherita']],
        ], new \DateTimeImmutable(self::NOON));
        for ($i = 0; $i < 3; ++$i) {
            $this->advance($order->number);
        }

        $this->assertSame(OrderStatus::Delivered, $this->orders()->get($order->number)->status);
        $this->assertSame([
            "Pronto : commande n° {$order->number} validée.",
            "Pronto : votre commande n° {$order->number} est au four.",
            "Pronto : votre commande n° {$order->number} est en livraison.",
            "Pronto : votre commande n° {$order->number} est livrée.",
        ], array_map(static fn ($sms) => $sms->message, $this->outbox()->sent));
        $this->assertSame(["#{$order->number} : 3 pizza(s)", "#{$order->number} au four"], $this->kitchenScreen()->lines);
        $this->assertSame(['+33612345678' => 31], $this->loyalty()->points);
    }

    public function testAPhoneOrderIsNumberedAndInvoiced(): void
    {
        $order = $this->receiveOrder('phone', "Bob;+33698765432;FR\n1 calzone\n1 margherita", new \DateTimeImmutable(self::NOON));

        $this->assertSame(1, $order->number);
        $this->assertSame(implode("\n", [
            'Pronto France SAS - 12 rue de la Pâte, 75011 Paris',
            'Commande n° 1',
            '1 x calzone : 12,00 €',
            '1 x margherita : 9,00 €',
            'Livraison : 2,50 €',
            'Total TTC : 23,50 € (dont TVA 10 % : 2,13 €)',
        ]), $this->invoice($order));
    }

    public function testAPartnerOrderFromBelgiumIsInvoicedInBelgium(): void
    {
        $order = $this->receiveOrder('partner', [
            'client' => ['full_name' => 'Chloé', 'phone_number' => '+32470123456', 'country_code' => 'BE'],
            'order_lines' => [['sku' => 'PZ-4FROM', 'qty' => 3]],
            'voucher' => '3POUR2',
        ], new \DateTimeImmutable(self::NOON));

        $invoice = explode("\n", $this->invoice($order));
        $this->assertSame('BelSms', $this->outbox()->sent[0]->provider);
        $this->assertStringStartsWith('Pronto Belgique SRL', $invoice[0]);
        $this->assertSame('Total TTC : 25,00 € (dont TVA 6 % : 1,41 €)', end($invoice));
    }

    public function testAnInvalidPhoneNumberIsRefused(): void
    {
        try {
            $this->receiveOrder('phone', "Bob;0698765432;FR\n1 calzone", new \DateTimeImmutable(self::NOON));
            $this->fail('La commande aurait dû être refusée');
        } catch (InvalidOrder) {
        }

        $this->assertSame(0, $this->orders()->count());
    }
}
