<?php

namespace App\Jobs;

use App\Services\WebhookService;
use AWS\CRT\Log;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendWebhookJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $backoff = [60, 300, 900];

    public function __construct(
        public string $event,
        public array $data
    ) {}

    public function handle(WebhookService $webhookService)
    {
        $webhookService->notify($this->event, $this->data);
        \Log::info('Webhook job started');
    }
}
