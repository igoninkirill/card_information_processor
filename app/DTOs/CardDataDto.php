<?php

namespace App\DTOs;

class CardDataDto
{
    protected readonly int $id;

    protected readonly string $info;

    protected readonly string $number;

    public function setId(int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function setInfo(string $info): static
    {
        $this->info = $info;

        return $this;
    }

    public function setNumber(string $number): static
    {
        $this->number = $number;

        return $this;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getInfo(): string
    {
        return $this->info;
    }

    public function getNumber(): string
    {
        return $this->number;
    }
}
