<?php

namespace App\Services;

use App\Contracts\CallbackNotificationInterface;
use App\Contracts\CardInfoInterface;
use App\Contracts\FileProcessorInterface;
use App\DTOs\CardDataDto;
use App\DTOs\CardInfoDto;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ExcelFileProcessor implements FileProcessorInterface
{
    public function __construct(
        protected CardInfoInterface $cardInfoService,
        protected CallbackNotificationInterface $notificationService
    ) {}

    public function process(string $filePath, string $callbackUrl): void
    {
        try {
            $spreadsheet = IOFactory::load(storage_path('app/' . $filePath));
            $worksheet = $spreadsheet->getActiveSheet();

            $this->addResultColumns($worksheet);
            $this->processRows($worksheet);

            $outputPath = 'processed/' . pathinfo($filePath, PATHINFO_FILENAME) . '_processed.xlsx';
            $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
            $writer->save(storage_path('app/' . $outputPath));

            $this->notificationService->send($outputPath, $callbackUrl);
        } catch (\Exception $e) {
            Log::error($e->getMessage());
        }
    }

    private function addResultColumns(Worksheet $worksheet): void
    {
        $worksheet->setCellValue('D1', 'card_type');
        $worksheet->setCellValue('E1', 'bank_name');
    }

    private function processRows(Worksheet $worksheet): void
    {
        $highestRow = $worksheet->getHighestRow();

        for ($row = 2; $row <= $highestRow; $row++) {
            $dto = new CardDataDto();
            $dto->setId($worksheet->getCell("A{$row}")->getValue());
            $dto->setInfo($worksheet->getCell("B{$row}")->getValue());
            $dto->setNumber($worksheet->getCell("C{$row}")->getValue());

            if ($this->isValidCardNumber($dto->getNumber())) {
                $cardInfo = $this->cardInfoService->getCardInfo($dto);

                $worksheet->setCellValue("D{$row}", $cardInfo->getPaymentSystem());
                $worksheet->setCellValue("E{$row}", $cardInfo->getBank());
            }
        }
    }

    private function isValidCardNumber(?string $number): bool
    {
        return $number && preg_match('/^\d{13,19}$/', $number);
    }
}
