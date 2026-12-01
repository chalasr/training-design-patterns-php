<?php

namespace Pronto\Undo;

interface CartCommand
{
    public function execute(): void;

    public function undo(): void;
}
