<?php

namespace App\Contracts;

interface CallbackNotificationInterface
{
    public function send(string $path, string $filePath): bool;
}
