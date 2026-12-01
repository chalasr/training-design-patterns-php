<?php

// Démonstration du formateur : php demos/object-pool.php

final class PaymentTerminal
{
    public static int $created = 0;
    public readonly int $id;
    private ?int $pendingAmount = null;

    public function __construct()
    {
        usleep(500_000);
        $this->id = ++self::$created;
    }

    public function charge(int $cents): string
    {
        $this->pendingAmount = $cents;

        return sprintf('terminal %d : %.2f € débités', $this->id, $cents / 100);
    }

    public function reset(): void
    {
        $this->pendingAmount = null;
    }
}

final class PoolExhausted extends RuntimeException
{
}

final class TerminalPool
{
    /** @var list<PaymentTerminal> */
    private array $idle = [];

    public function __construct(int $size)
    {
        for ($i = 0; $i < $size; ++$i) {
            $this->idle[] = new PaymentTerminal();
        }
    }

    public function acquire(): PaymentTerminal
    {
        return array_pop($this->idle) ?? throw new PoolExhausted('aucun terminal libre');
    }

    public function release(PaymentTerminal $terminal): void
    {
        $terminal->reset();
        $this->idle[] = $terminal;
    }

    public function use(callable $payment): mixed
    {
        $terminal = $this->acquire();
        try {
            return $payment($terminal);
        } finally {
            $this->release($terminal);
        }
    }
}

function withoutPool(int $payments): void
{
    PaymentTerminal::$created = 0;
    $start = microtime(true);
    for ($i = 0; $i < $payments; ++$i) {
        (new PaymentTerminal())->charge(1000 + $i);
    }
    printf("sans pool : %d paiements, %d terminaux créés, %.1f s\n", $payments, PaymentTerminal::$created, microtime(true) - $start);
}

function withPool(int $payments): void
{
    PaymentTerminal::$created = 0;
    $start = microtime(true);
    $pool = new TerminalPool(2);
    for ($i = 0; $i < $payments; ++$i) {
        $pool->use(fn (PaymentTerminal $terminal) => $terminal->charge(1000 + $i));
    }
    printf("avec un pool de 2 : %d paiements, %d terminaux créés, %.1f s (création comprise)\n", $payments, PaymentTerminal::$created, microtime(true) - $start);
}

function exhaustion(): void
{
    $pool = new TerminalPool(2);
    $pool->acquire();
    $pool->acquire();
    try {
        $pool->acquire();
    } catch (PoolExhausted $e) {
        echo "pool épuisé : deux terminaux empruntés et jamais rendus, le troisième paiement échoue : {$e->getMessage()}\n";
    }
}

withoutPool(6);
withPool(6);
exhaustion();
