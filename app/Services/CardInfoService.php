<?php

namespace App\Services;

use App\Contracts\CardInfoInterface;
use App\DTOs\CardDataDto;
use App\DTOs\CardInfoDto;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CardInfoService implements CardInfoInterface
{
    private const TIMEOUT = 10;
    private const API_URL = 'https://lookup.binlist.net/';

    public function getCardInfo(CardDataDto $dto): CardInfoDto
    {
        $bin = substr($dto->getNumber(), 0, 8);
        $cardInfoDto = new CardInfoDto();

        try {
            $response = Http::timeout(self::TIMEOUT)
                ->get(self::API_URL . $bin);

            if ($response->successful()) {
                $data = $response->json();

                $cardInfoDto->setId($dto->getId());
                $cardInfoDto->setInfo($dto->getInfo());
                $cardInfoDto->setNumber($dto->getNumber());
                $cardInfoDto->setPaymentSystem($data['scheme'] ?? 'unknown');
                $cardInfoDto->setBank($data['bank']['name'] ?? 'unknown');
            } else {
                $this->setFallbackData($cardInfoDto, $dto, 'API request failed');
            }
        } catch (\Exception $e) {
            Log::error('Card info API error: ' . $e->getMessage());
            $this->setFallbackData($cardInfoDto, $dto, $e->getMessage());
        }

        return $cardInfoDto;
    }

    private function setFallbackData(CardInfoDto $cardInfoDto, CardDataDto $dto, string $error): void
    {
        $cardInfoDto->setId($dto->getId());
        $cardInfoDto->setInfo($dto->getInfo());
        $cardInfoDto->setNumber($dto->getNumber());
        $cardInfoDto->setPaymentSystem('unknown');
        $cardInfoDto->setBank('unknown');
    }
}
