<?php

namespace App\Contracts;

interface FileProcessorInterface
{
    public function process(string $filePath, string $callbackUrl): void;
}
