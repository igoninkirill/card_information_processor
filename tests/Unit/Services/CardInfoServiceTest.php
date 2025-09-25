<?php

namespace Tests\Unit\Services;

use Tests\TestCase;
use App\Services\CardInfoService;
use App\DTOs\CardDataDto;
use App\DTOs\CardInfoDto;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\Request;

class CardInfoServiceTest extends TestCase
{
    private CardInfoService $cardInfoService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->cardInfoService = new CardInfoService();
    }

    public function test_get_card_info_successful(): void
    {
        Http::fake([
            'https://lookup.binlist.net/12345678' => Http::response([
                'scheme' => 'visa',
                'bank' => ['name' => 'Sberbank']
            ], 200)
        ]);

        $cardDataDto = new CardDataDto();
        $cardDataDto->setId(1);
        $cardDataDto->setInfo('Test Card');
        $cardDataDto->setNumber('1234567812345678');

        $result = $this->cardInfoService->getCardInfo($cardDataDto);

        $this->assertInstanceOf(CardInfoDto::class, $result);
        $this->assertEquals('visa', $result->getPaymentSystem());
        $this->assertEquals('Sberbank', $result->getBank());
        $this->assertEquals(1, $result->getId());
        $this->assertEquals('Test Card', $result->getInfo());

        Http::assertSent(function (Request $request) {
            return $request->url() === 'https://lookup.binlist.net/12345678';
        });
    }

    public function test_get_card_info_api_failure(): void
    {
        Http::fake([
            'https://lookup.binlist.net/12345678' => Http::response([], 500)
        ]);

        $cardDataDto = new CardDataDto();
        $cardDataDto->setId(1);
        $cardDataDto->setInfo('Test Card');
        $cardDataDto->setNumber('1234567812345678');

        $result = $this->cardInfoService->getCardInfo($cardDataDto);

        $this->assertInstanceOf(CardInfoDto::class, $result);
        $this->assertEquals('unknown', $result->getPaymentSystem());
        $this->assertEquals('unknown', $result->getBank());
        $this->assertEquals(1, $result->getId());
    }

    public function test_get_card_info_timeout(): void
    {
        Http::fake([
            'https://lookup.binlist.net/12345678' => Http::response([], 408)
        ]);

        $cardDataDto = new CardDataDto();
        $cardDataDto->setId(1);
        $cardDataDto->setInfo('Test');
        $cardDataDto->setNumber('1234567812345678');

        $result = $this->cardInfoService->getCardInfo($cardDataDto);

        $this->assertEquals('unknown', $result->getPaymentSystem());
        $this->assertEquals('unknown', $result->getBank());
    }

    public function test_bin_extraction_from_card_number(): void
    {
        Http::fake();

        $cardDataDto = new CardDataDto();
        $cardDataDto->setId(1);
        $cardDataDto->setInfo('Test');
        $cardDataDto->setNumber('1234567890123456');

        $this->cardInfoService->getCardInfo($cardDataDto);

        Http::assertSent(function (Request $request) {
            return $request->url() === 'https://lookup.binlist.net/12345678';
        });
    }
}
