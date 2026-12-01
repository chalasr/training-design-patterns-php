<?php

namespace Pronto\Tests;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Pronto\Menu\Menu;
use Pronto\Order\Customer;
use Pronto\Order\Order;
use Pronto\Order\OrderLine;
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
        $this->assertSame(250, Pricing::computeTotal($this->orderOf(['reine' => 1]))->deliveryFee);
    }

    public function testDeliveryIsFreeFrom25Euros(): void
    {
        $this->assertSame(0, Pricing::computeTotal($this->orderOf(['reine' => 1, 'calzone' => 1, 'margherita' => 1]))->deliveryFee);
    }

    public function testStudentsGet20PercentOff(): void
    {
        $this->assertSame(440, Pricing::computeTotal($this->orderOf(['reine' => 2], 'ETUDIANT', isStudent: true))->discount);
    }

    public function testTheStudentCodeIsRefusedToNonStudents(): void
    {
        $this->expectException(PromotionRefused::class);

        Pricing::computeTotal($this->orderOf(['reine' => 2], 'ETUDIANT'));
    }

    public function testHappyHourGives10PercentOffBetween6And7Pm(): void
    {
        $this->assertSame(220, Pricing::computeTotal($this->orderOf(['reine' => 2], 'HAPPYHOUR', hour: 18))->discount);
        $this->assertSame(0, Pricing::computeTotal($this->orderOf(['reine' => 2], 'HAPPYHOUR', hour: 19))->discount);
    }

    public function testTheCheapestPizzaOfEveryThreeIsFree(): void
    {
        $this->assertSame(900, Pricing::computeTotal($this->orderOf(['reine' => 2, 'margherita' => 1], '3POUR2'))->discount);
    }

    public function testAnUnknownCodeIsRefused(): void
    {
        $this->expectException(PromotionRefused::class);

        Pricing::computeTotal($this->orderOf(['reine' => 1], 'GRATUIT'));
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

    /**
     * @param array<string, int> $pizzas
     */
    private function orderOf(array $pizzas, ?string $promoCode = null, bool $isStudent = false, int $hour = 12): Order
    {
        $lines = [];
        foreach ($pizzas as $name => $quantity) {
            $lines[] = new OrderLine(Menu::pizza($name), $quantity);
        }

        return new Order(
            new Customer('Alice', '+33612345678', isStudent: $isStudent),
            'web',
            new \DateTimeImmutable(sprintf('2026-12-02 %02d:00', $hour)),
            $lines,
            $promoCode,
        );
    }
}
