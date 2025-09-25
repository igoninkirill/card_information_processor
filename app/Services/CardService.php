<?php

namespace App\Services;

use App\Http\Requests\StoreCardRequest;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class CardService
{
    public function store(StoreCardRequest $request): bool
    {
        $file = $request->file('file');
        $fileHash = Str::random(32);
        $filePath = $file->storeAs('uploads', $fileHash . '.' . $file->extension());

        return true;
    }
}
