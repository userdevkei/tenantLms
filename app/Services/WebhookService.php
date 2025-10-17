<?php

namespace App\Services;

use App\Models\Webhook;
use App\Models\WebhookLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WebhookService
{
    public function notify(string $event, array $data)
    {
        // Check if webhooks are globally enabled
        if (!config('webhooks.enabled', true)) {
            return;
        }
        // Get endpoint from database settings
        $setting = Webhook::where(['event' => $event, 'is_enabled' => 1])->first();

        if (!$setting) {
            Log::info("No webhook endpoint configured for event: {$event}");
            return;
        }

        $url = env('WEBHOOK_USER_CREATED_URL').$setting->endpoint_url;

        $this->send($event, $url, $data, $setting->headers ?? []);
    }

    protected function send(string $event, string $url, array $data, array $headers = [])
    {
        $payload = [
            'event' => $event,
            'timestamp' => now()->toIso8601String(),
            'data' => $data,
        ];

        // Add signature for security
        $signature = $this->generateSignature($payload);

        $defaultHeaders = [
            'Content-Type' => 'application/json',
            'X-Event-Type' => $event,
            'X-Webhook-Signature' => $signature,
        ];

        $allHeaders = array_merge($defaultHeaders, $headers);

        $log = WebhookLog::create([
            'event' => $event,
            'endpoint_url' => $url,
            'payload' => $payload,
            'sent_at' => now(),
        ]);

        try {
            $response = Http::withHeaders($allHeaders)
                ->timeout(config('webhooks.timeout', 30))
                ->retry(
                    config('webhooks.retry_times', 3),            // times
                    config('webhooks.retry_delay', 100),          // ms
                    function ($exception, $request) use ($log) {  // condition
                        $log->increment('retry_count');
                        return true;
                    }
                )
                ->post($url, $payload);

//            $response = Http::withHeaders($allHeaders)
//                ->timeout(config('webhooks.timeout', 30))
//                /*->retry(
//                    config('webhooks.retry_times', 3),
//                    function ($exception, $request) use ($log) {
//                        $log->increment('retry_count');
//                        return true;
//                    },
//                    config('webhooks.retry_delay.0', 100)
//                )*/
//                ->retry(
//                    config('webhooks.retry_times', 3),      // how many times
//                    config('webhooks.retry_delay', 100),    // delay in ms
//                    function ($exception, $request) use ($log) {
//                        $log->increment('retry_count');
//                        return true; // retry on all exceptions
//                    }
//                )
//                ->post($url, $payload);

            $success = $response->successful();

            $log->update([
                'status_code' => $response->status(),
                'response' => substr($response->body(), 0, 1000),
                'success' => $success,
            ]);

            if ($success) {
                Log::info("Webhook sent successfully", [
                    'event' => $event,
                    'url' => $url,
                    'status' => $response->status(),
                ]);
            } else {
                Log::warning("Webhook failed", [
                    'event' => $event,
                    'url' => $url,
                    'status' => $response->status(),
                    'response' => $response->body(),
                ]);
            }
            return $success;

        } catch (\Exception $e) {
            Log::error('Webhook delivery failed', [
                'event' => $event,
                'url' => $url,
                'error' => $e->getMessage(),
            ]);

            $log->update([
                'status_code' => 0,
                'response' => $e->getMessage(),
                'success' => false,
            ]);

            return false;
        }
    }

    protected function generateSignature(array $payload): string
    {
        $secret = config('webhooks.secret_key');
        return hash_hmac('sha256', json_encode($payload), $secret);
    }

    public function verifySignature(string $signature, array $payload): bool
    {
        $expectedSignature = $this->generateSignature($payload);
        return hash_equals($expectedSignature, $signature);
    }
}
