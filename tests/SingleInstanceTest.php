<?php

namespace Pronto\Tests;

use PHPUnit\Framework\Attributes\Group;
use Pronto\Database;
use Pronto\OrderIntake;
use Pronto\OrderRepository;
use Pronto\OrderService;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

#[Group('tp1')]
final class SingleInstanceTest extends KernelTestCase
{
    public function testNobodyReachesTheDatabaseThroughAGlobalAccess(): void
    {
        $this->assertSame([], (new \ReflectionClass(Database::class))->getMethods(\ReflectionMethod::IS_STATIC), 'Database ne doit plus avoir de méthode statique');
    }

    public function testEachObjectReceivesWhatItNeedsInItsConstructor(): void
    {
        $this->assertSame([Database::class], $this->constructorTypes(OrderRepository::class));
        $this->assertContains(OrderRepository::class, $this->constructorTypes(OrderService::class));
        $this->assertSame([OrderService::class], $this->constructorTypes(OrderIntake::class));
    }

    public function testTheApplicationHasASingleDatabaseSharedByEveryone(): void
    {
        $container = self::getContainer();

        $database = $container->get(Database::class);
        $service = $container->get(OrderService::class);

        $this->assertSame($database, $container->get(Database::class));
        $this->assertSame($database, $this->property($this->property($service, 'orders'), 'database'));
    }

    private function property(object $object, string $name): mixed
    {
        return (new \ReflectionProperty($object, $name))->getValue($object);
    }

    /**
     * @return list<string>
     */
    private function constructorTypes(string $class): array
    {
        $constructor = (new \ReflectionClass($class))->getConstructor();

        return array_map(static fn (\ReflectionParameter $p) => (string) $p->getType(), $constructor?->getParameters() ?? []);
    }
}
