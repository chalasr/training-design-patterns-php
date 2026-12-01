<?php

namespace Pronto\Tests;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Pronto\Pricing\HappyHour;
use Pronto\Pricing\Pricing;
use Pronto\Pricing\Promotion;
use Pronto\Pricing\PromotionRefused;
use Pronto\Pricing\StudentDiscount;
use Pronto\Pricing\ThreeForTwo;
use Pronto\Pricing\TuesdayDeal;

final class PricingTest extends TestCase
{
    public function testDeliveryIsChargedBelow25Euros(): void
    {
        $order = OrderBuilder::anOrder()->withPizza('reine')->build();

        $this->assertSame(250, Pricing::computeTotal($order)->deliveryFee);
    }

    public function testDeliveryIsFreeFrom25Euros(): void
    {
        $order = OrderBuilder::anOrder()->withPizza('reine')->withPizza('calzone')->withPizza('margherita')->build();

        $this->assertSame(0, Pricing::computeTotal($order)->deliveryFee);
    }

    public function testStudentsGet20PercentOff(): void
    {
        $order = OrderBuilder::anOrder()->withPizza('reine', 2)->withPromoCode('ETUDIANT')->forAStudent()->build();

        $this->assertSame(440, Pricing::computeTotal($order)->discount);
    }

    public function testTheStudentCodeIsRefusedToNonStudents(): void
    {
        $this->expectException(PromotionRefused::class);

        Pricing::computeTotal(OrderBuilder::anOrder()->withPizza('reine', 2)->withPromoCode('ETUDIANT')->build());
    }

    public function testHappyHourGives10PercentOffBetween6And7Pm(): void
    {
        $happyHour = OrderBuilder::anOrder()->withPizza('reine', 2)->withPromoCode('HAPPYHOUR');

        $this->assertSame(220, Pricing::computeTotal($happyHour->placedAt('2026-12-03 18:00')->build())->discount);
        $this->assertSame(0, Pricing::computeTotal($happyHour->placedAt('2026-12-03 19:00')->build())->discount);
    }

    public function testTheCheapestPizzaOfEveryThreeIsFree(): void
    {
        $order = OrderBuilder::anOrder()->withPizza('reine', 2)->withPizza('margherita')->withPromoCode('3POUR2')->build();

        $this->assertSame(900, Pricing::computeTotal($order)->discount);
    }

    public function testAnUnknownCodeIsRefused(): void
    {
        $this->expectException(PromotionRefused::class);

        Pricing::computeTotal(OrderBuilder::anOrder()->withPizza('reine')->withPromoCode('GRATUIT')->build());
    }

    #[Group('tp6')]
    public function testEachPromotionIsAStrategyThatComputesItsDiscount(): void
    {
        $order = OrderBuilder::anOrder()->withPizza('reine', 2)->withPizza('margherita')->forAStudent()->placedAt('2026-12-08 18:30')->build();
        $promotions = [
            [new StudentDiscount(20), 620],
            [new HappyHour(10, 18), 310],
            [new ThreeForTwo(), 900],
            [new TuesdayDeal(200), 600],
        ];

        foreach ($promotions as [$promotion, $discount]) {
            $this->assertInstanceOf(Promotion::class, $promotion);
            $this->assertSame($discount, $promotion->discount($order), $promotion::class);
        }
    }

    #[Group('tp6')]
    public function testOnTuesdaysEachPizzaIs2EurosOff(): void
    {
        $order = OrderBuilder::anOrder()->withPizza('reine', 2)->withPromoCode('MARDI')->placedAt('2026-12-08 12:00')->build();

        $this->assertSame(400, Pricing::computeTotal($order)->discount);
    }

    #[Group('tp6')]
    public function testTheTuesdayCodeGivesNothingOnOtherDays(): void
    {
        $order = OrderBuilder::anOrder()->withPizza('reine', 2)->withPromoCode('MARDI')->placedAt('2026-12-03 12:00')->build();

        $this->assertSame(0, Pricing::computeTotal($order)->discount);
    }

    #[Group('tp6')]
    public function testPricingKnowsNoPromotionInParticular(): void
    {
        $source = file_get_contents((new \ReflectionClass(Pricing::class))->getFileName());

        $this->assertDoesNotMatchRegularExpression('/else\s*if/', $source, 'Le if/elseif sur le code promo doit disparaître');
        $this->assertStringNotContainsString('isStudent', $source, 'La règle étudiante appartient à sa promotion');
    }
}
