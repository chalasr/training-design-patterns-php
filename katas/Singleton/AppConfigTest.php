<?php

namespace Katas\Singleton;

use PHPUnit\Framework\TestCase;

final class AppConfigTest extends TestCase
{
    protected function tearDown(): void
    {
        AppConfig::resetInstance();
    }

    public function testTwoCallsReturnTheSameInstance(): void
    {
        $this->assertSame(AppConfig::instance(), AppConfig::instance());
    }

    public function testNobodyCanCreateASecondInstance(): void
    {
        $this->assertFalse((new \ReflectionMethod(AppConfig::class, '__construct'))->isPublic(), 'new AppConfig() doit être interdit');
        $this->assertFalse((new \ReflectionMethod(AppConfig::class, '__clone'))->isPublic(), 'clone doit être interdit');
    }

    public function testASettingChangedOnceIsSeenEverywhere(): void
    {
        AppConfig::instance()->timezone = 'Europe/Brussels';

        $this->assertSame('Europe/Brussels', AppConfig::instance()->timezone);
    }

    public function testTheNextTestStartsFromTheDefaultSettings(): void
    {
        $this->assertSame('Europe/Paris', AppConfig::instance()->timezone);
    }
}
