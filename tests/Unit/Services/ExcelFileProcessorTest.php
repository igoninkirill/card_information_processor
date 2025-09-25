<?php

namespace Tests\Unit\Services;

use App\Services\CallbackNotificationService;
use App\Services\CardInfoService;
use Tests\TestCase;
use App\Services\ExcelFileProcessor;
use App\Contracts\CardInfoInterface;
use App\Contracts\CallbackNotificationInterface;
use App\DTOs\CardDataDto;
use App\DTOs\CardInfoDto;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use Illuminate\Support\Facades\Storage;

class ExcelFileProcessorTest extends TestCase
{
    private CardInfoInterface $cardInfoService;
    private CallbackNotificationInterface $notificationService;
    private ExcelFileProcessor $excelProcessor;

    protected function setUp(): void
    {
        parent::setUp();

        $this->cardInfoService = $this->createMock(CardInfoService::class);
        $this->notificationService = $this->createMock(CallbackNotificationService::class);

        $this->excelProcessor = new ExcelFileProcessor(
            $this->cardInfoService,
            $this->notificationService
        );

        Storage::fake('local');
    }

    public function test_process_excel_file_successfully(): void
    {
        $filePath = $this->createTestExcelFile();
        $callbackUrl = 'https://example.com/callback';

        $cardInfoDto = new CardInfoDto();
        $cardInfoDto->setId(1);
        $cardInfoDto->setPaymentSystem('visa');
        $cardInfoDto->setBank('Sberbank');

        $this->cardInfoService->method('getCardInfo')
            ->willReturn($cardInfoDto);

        $this->notificationService->expects($this->once())
            ->method('send')
            ->with($this->stringContains('_processed.xlsx'), $callbackUrl);

        $this->excelProcessor->process($filePath, $callbackUrl);

        $outputPath = storage_path('app/processed/test_processed.xlsx');
        $this->assertFileExists($outputPath);
    }

    public function test_add_result_columns(): void
    {
        $spreadsheet = new Spreadsheet();
        $worksheet = $spreadsheet->getActiveSheet();

        $processor = new \ReflectionClass(ExcelFileProcessor::class);
        $method = $processor->getMethod('addResultColumns');
        $method->setAccessible(true);
        $method->invokeArgs($this->excelProcessor, [$worksheet]);

        $this->assertEquals('card_type', $worksheet->getCell('D1')->getValue());
        $this->assertEquals('bank_name', $worksheet->getCell('E1')->getValue());
    }

    public function test_is_valid_card_number(): void
    {
        $processor = new \ReflectionClass(ExcelFileProcessor::class);
        $method = $processor->getMethod('isValidCardNumber');
        $method->setAccessible(true);

        $this->assertTrue($method->invokeArgs($this->excelProcessor, ['4111111111111111']));
        $this->assertTrue($method->invokeArgs($this->excelProcessor, ['1234567890123456']));
        $this->assertFalse($method->invokeArgs($this->excelProcessor, ['123'])); // Слишком короткий
        $this->assertFalse($method->invokeArgs($this->excelProcessor, ['123abc456def789'])); // Буквы
        $this->assertFalse($method->invokeArgs($this->excelProcessor, [''])); // Пустая строка
        $this->assertFalse($method->invokeArgs($this->excelProcessor, [null])); // Null
    }

    private function createTestExcelFile(): string
    {
        $spreadsheet = new Spreadsheet();
        $worksheet = $spreadsheet->getActiveSheet();

        $worksheet->setCellValue('A1', 'id');
        $worksheet->setCellValue('B1', 'info');
        $worksheet->setCellValue('C1', 'number');

        $worksheet->setCellValue('A2', 1);
        $worksheet->setCellValue('B2', 'Test Card 1');
        $worksheet->setCellValue('C2', '4111111111111111');

        $worksheet->setCellValue('A3', 2);
        $worksheet->setCellValue('B3', 'Test Card 2');
        $worksheet->setCellValue('C3', '5500000000000004');

        $filename = 'test.xlsx';
        $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
        $fullPath = storage_path('app/uploads/' . $filename);
        $writer->save($fullPath);

        return 'uploads/' . $filename;
    }

    protected function tearDown(): void
    {
        if (file_exists(storage_path('app/uploads/test.xlsx'))) {
            unlink(storage_path('app/uploads/test.xlsx'));
        }
        if (file_exists(storage_path('app/processed/test_processed.xlsx'))) {
            unlink(storage_path('app/processed/test_processed.xlsx'));
        }

        parent::tearDown();
    }
}
