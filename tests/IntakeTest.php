<?php

namespace Pronto\Tests;

use PHPUnit\Framework\Attributes\Group;
use Pronto\Intake\KioskIntake;
use Pronto\Intake\KioskReader;
use Pronto\Intake\PartnerIntake;
use Pronto\Intake\PartnerReader;
use Pronto\Intake\PhoneIntake;
use Pronto\Intake\PhoneReader;
use Pronto\Intake\WebIntake;
use Pronto\Intake\WebReader;
use Pronto\InvalidOrder;
use Pronto\Menu\InvalidPizza;
use Pronto\OrderIntake;

#[Group('tp2')]
final class IntakeTest extends PizzeriaTestCase
{
    private const string NOON = '2026-12-02 12:00';

    public function testEachChannelHasItsOwnIntakeThatCreatesItsOwnReader(): void
    {
        $this->assertTrue((new \ReflectionClass(OrderIntake::class))->isAbstract(), 'OrderIntake doit être abstraite');
        $this->assertTrue((new \ReflectionMethod(OrderIntake::class, 'createReader'))->isAbstract(), 'createReader() est la méthode de fabrication');

        $expected = [
            WebIntake::class => ['web', WebReader::class],
            PhoneIntake::class => ['phone', PhoneReader::class],
            PartnerIntake::class => ['partner', PartnerReader::class],
            KioskIntake::class => ['kiosk', KioskReader::class],
        ];
        foreach ($expected as $intakeClass => [$channel, $readerClass]) {
            $intake = self::getContainer()->get($intakeClass);

            $this->assertInstanceOf(OrderIntake::class, $intake);
            $this->assertSame($channel, $intake->channel());
            $this->assertInstanceOf($readerClass, (new \ReflectionMethod($intake, 'createReader'))->invoke($intake));
        }
        $this->assertStringNotContainsString("'web'", file_get_contents((new \ReflectionClass(OrderIntake::class))->getFileName()), 'Le if/elseif sur le canal doit disparaître d\'OrderIntake');
    }

    public function testEachChannelReadsItsOwnFormat(): void
    {
        $now = new \DateTimeImmutable(self::NOON);
        $web = $this->receiveOrder('web', ['customer' => ['name' => 'Alice', 'phone' => '+33612345678'], 'items' => [['pizza' => 'reine']]], $now);
        $phone = $this->receiveOrder('phone', "Bob;+33698765432;FR\n1 reine", $now);
        $partner = $this->receiveOrder('partner', [
            'client' => ['full_name' => 'Chloé', 'phone_number' => '+33611111111', 'country_code' => 'FR'],
            'order_lines' => [['sku' => 'PZ-REINE', 'qty' => 1]],
        ], $now);

        $this->assertSame(['web', 'phone', 'partner'], [$web->channel, $phone->channel, $partner->channel]);
        $this->assertSame(['Alice', 'Bob', 'Chloé'], [$web->customer->name, $phone->customer->name, $partner->customer->name]);
    }

    public function testAKioskOrderGroupsIdenticalPizzas(): void
    {
        $order = $this->receiveOrder('kiosk', ['phone' => '+33612345678', 'pizzas' => ['reine', 'reine', 'margherita']], new \DateTimeImmutable(self::NOON));

        $this->assertSame('kiosk', $order->channel);
        $this->assertSame('Client borne', $order->customer->name);
        $this->assertSame([['reine', 2], ['margherita', 1]], array_map(static fn ($line) => [$line->pizza->name, $line->quantity], $order->lines));
        $this->assertNull($order->promoCode);
    }

    public function testAnUnknownChannelIsRefused(): void
    {
        $this->expectException(InvalidOrder::class);

        $this->receiveOrder('fax', '2 reine', new \DateTimeImmutable(self::NOON));
    }

    #[Group('tp4')]
    public function testAWebOrderCanContainAHalfAndHalfPizza(): void
    {
        $order = $this->receiveOrder('web', [
            'customer' => ['name' => 'Alice', 'phone' => '+33612345678'],
            'items' => [['custom' => ['size' => 'L', 'left' => ['jambon'], 'right' => ['chevre', 'miel']]]],
        ], new \DateTimeImmutable(self::NOON));

        $this->assertSame(1750, $order->lines[0]->pizza->price);
        $this->assertSame(['jambon'], $order->lines[0]->pizza->leftToppings);
    }

    #[Group('tp4')]
    public function testAWebOrderWithASingleHalfIsRefused(): void
    {
        $this->expectException(InvalidPizza::class);

        $this->receiveOrder('web', [
            'customer' => ['name' => 'Alice', 'phone' => '+33612345678'],
            'items' => [['custom' => ['size' => 'L', 'left' => ['jambon']]]],
        ], new \DateTimeImmutable(self::NOON));
    }
}
