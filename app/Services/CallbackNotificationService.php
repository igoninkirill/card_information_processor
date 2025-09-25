<?php

namespace App\Services;

use App\Contracts\CallbackNotificationInterface;
use Illuminate\Support\Facades\Http;

class CallbackNotificationService implements CallbackNotificationInterface
{
    public function send(string $path, string $filePath): bool
    {
        $fullPath = storage_path('app/' . $filePath);

        if (!file_exists($fullPath)) {
            return false;
        }

        try {
            Http::attach('file', $fullPath)
                ->timeout(10)
                ->post($path);

            return true;
        } catch (\Exception $e) {
            return false;
        }
    }
}
