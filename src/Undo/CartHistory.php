<?php

namespace Pronto\Undo;

final class CartHistory
{
    /** @var list<CartCommand> */
    private array $done = [];
    /** @var list<CartCommand> */
    private array $undone = [];

    public function run(CartCommand $command): void
    {
        $command->execute();
        $this->done[] = $command;
        $this->undone = [];
    }

    public function undo(): void
    {
        $command = array_pop($this->done);
        if (null !== $command) {
            $command->undo();
            $this->undone[] = $command;
        }
    }

    public function redo(): void
    {
        $command = array_pop($this->undone);
        if (null !== $command) {
            $command->execute();
            $this->done[] = $command;
        }
    }
}
