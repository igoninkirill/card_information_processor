<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCardRequest;
use App\Services\CardService;
use Illuminate\Http\Request;

class CardController extends Controller
{
    public function __construct(protected CardService $cardService)
    {}

    public function store(StoreCardRequest $request)
    {
        $this->cardService->store($request);

        return response()->json([
            'message' => 'success',
        ], 200);
    }
}
