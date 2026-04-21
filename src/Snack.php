<?php

namespace SnackLibrary;

abstract class Snack
{
    protected string $name;
    protected string $chocolate;
    protected array $toppings;

    public function prepare(): void
    {
        echo "Началось создание snack-а " . $this->name . "\n";
        echo "Добавляется шоколад " . $this->chocolate . "\n";
        echo "Добавлены начинок: " . implode(', ', $this->toppings) . "\n";
    }

    public function cut(): void
    {
        echo "snack нужно резать по вертикали\n";
    }
}
