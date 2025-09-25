<?php

namespace App\DTOs;

class CardInfoDto
{
    protected readonly int $id;

    protected readonly string $info;

    protected readonly string $number;

    protected readonly string $paymentSystem;

    protected readonly string $bank;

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

    public function setPaymentSystem(string $paymentSystem): static
    {
        $this->paymentSystem = $paymentSystem;

        return $this;
    }

    public function setBank(string $bank): static
    {
        $this->bank = $bank;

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

    public function getPaymentSystem(): string
    {
        return $this->paymentSystem;
    }

    public function getBank(): string
    {
        return $this->bank;
    }
}
