<?php

namespace App\Contracts;

use App\DTOs\CardDataDto;
use App\DTOs\CardInfoDto;

interface CardInfoInterface
{
    public function getCardInfo(CardDataDto $dto): CardInfoDto;
}
