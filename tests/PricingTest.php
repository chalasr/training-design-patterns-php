<?php

namespace Pronto\Tests;

use PHPUnit\Framework\TestCase;
use Pronto\Menu\Menu;
use Pronto\Order\Customer;
use Pronto\Order\Order;
use Pronto\Order\OrderLine;
use Pronto\Pricing\Pricing;
use Pronto\Pricing\PromotionRefused;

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
