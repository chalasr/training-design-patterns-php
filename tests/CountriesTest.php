<?php

namespace Pronto\Tests;

use PHPUnit\Framework\Attributes\Group;
use Pronto\Country\BelgiumKit;
use Pronto\Country\CountryKit;
use Pronto\Country\CountryKits;
use Pronto\Country\FranceKit;
use Pronto\Country\LuxembourgKit;
use Pronto\Country\UnservedCountry;
use Pronto\Invoice;
use Pronto\Notification\Notifications;
use Pronto\OrderIntake;
use Pronto\OrderService;

#[Group('tp3')]
final class CountriesTest extends PizzeriaTestCase
{
    public function testAKitCreatesProductsOfASingleCountry(): void
    {
        $cases = [
            [new FranceKit(), '+33612345678', '+32470123456', 'SmsFrance', 'Pronto France'],
            [new BelgiumKit(), '+32470123456', '+33612345678', 'BelSms', 'Pronto Belgique'],
            [new LuxembourgKit(), '+352621123456', '+33612345678', 'LuxSms', 'Pronto Luxembourg'],
        ];
        foreach ($cases as [$kit, $phone, $foreignPhone, $provider, $company]) {
            $this->assertInstanceOf(CountryKit::class, $kit);
            $validator = $kit->createPhoneValidator();
            $kit->createSmsGateway()->send($phone, 'Bonjour');

            $this->assertTrue($validator->isValid($phone));
            $this->assertFalse($validator->isValid($foreignPhone));
            $this->assertSame($provider, end($this->outbox()->sent)->provider);
            $this->assertStringStartsWith($company, $kit->createInvoiceFormatter()->header());
        }
    }

    public function testEachCountryHasItsKit(): void
    {
        $this->assertInstanceOf(FranceKit::class, CountryKits::for('FR'));
        $this->assertInstanceOf(BelgiumKit::class, CountryKits::for('BE'));
        $this->assertInstanceOf(LuxembourgKit::class, CountryKits::for('LU'));
    }

    public function testALuxembourgOrderIsValidatedTextedAndInvoicedInLuxembourg(): void
    {
        $order = $this->receiveOrder('web', [
            'customer' => ['name' => 'Léa', 'phone' => '+352621123456', 'country' => 'LU'],
            'items' => [['pizza' => 'margherita']],
        ], new \DateTimeImmutable('2026-12-02 12:00'));

        $invoice = explode("\n", $this->invoice($order));
        $this->assertSame('LuxSms', $this->outbox()->sent[0]->provider);
        $this->assertStringStartsWith('Pronto Luxembourg SARL', $invoice[0]);
        $this->assertSame('Total TTC : 11,50 € (dont TVA 3 % : 0,33 €)', end($invoice));
    }

    public function testNothingDecidesByCountryOutsideTheKits(): void
    {
        $this->assertFalse(method_exists(Notifications::class, 'sendSms'), 'Notifications::sendSms() doit disparaître');
        foreach ([OrderIntake::class, OrderService::class, Invoice::class] as $class) {
            $source = file_get_contents((new \ReflectionClass($class))->getFileName());
            $this->assertDoesNotMatchRegularExpression("/'(FR|BE|LU)'/", $source, "$class ne doit plus tester le pays");
        }
    }

    public function testAnUnservedCountryIsRefused(): void
    {
        $this->expectException(UnservedCountry::class);

        CountryKits::for('DE');
    }
}
