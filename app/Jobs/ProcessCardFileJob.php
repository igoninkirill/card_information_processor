<?php

namespace App\Jobs;

use App\Contracts\FileProcessorInterface;
use App\Services\CardService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ProcessCardFileJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public string $filePath,
        public string $callbackUrl,
    ){}

    /**
     * Execute the job.
     */
    public function handle(FileProcessorInterface $service): void
    {
        $service->process($filePath, $callbackUrl);
    }
}
