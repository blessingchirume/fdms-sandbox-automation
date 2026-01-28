<?php

namespace App\Services\Zimra;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ZimraHttpClient
{
    public function submitInvoice(array $payload): array
    {
        $endpoint = config('services.zimra.receipt_endpoint', env('ZIMRA_RECEIPT_ENDPOINT', '/receipts/submit'));
        return $this->send($endpoint, $payload, 'Invoice');
    }

    public function submitCreditNote(array $payload): array
    {
        $endpoint = config('services.zimra.credit_endpoint', env('ZIMRA_CREDIT_ENDPOINT', '/api/taxinfo/submit-credit-note'));
        return $this->send($endpoint, $payload, 'CreditNote');
    }

    public function submitDebitNote(array $payload): array
    {
        $endpoint = config('services.zimra.debit_endpoint', env('ZIMRA_DEBIT_ENDPOINT', '/api/taxinfo/submit-debit-note'));
        return $this->send($endpoint, $payload, 'DebitNote');
    }

    private function send(string $endpoint, array $payload, string $label): array
    {
        $baseUrl = rtrim(config('services.zimra.base_url', env('ZIMRA_BASE_URL', '')), '/');
        $timeout = (int) env('ZIMRA_HTTP_TIMEOUT', 30);
        $token = env('ZIMRA_TOKEN');

        $url = $baseUrl . '/' . ltrim($endpoint, '/');

        $client = Http::timeout($timeout)
            ->retry(2, 1000)
            ->acceptJson();

        if ($token) {
            $client = $client->withToken($token);
        }

        try {
            Log::info("[ZIMRA] Submitting {$label}", [
                'url' => $url,
                'payload' => $payload,
            ]);

            $response = $client->post($url, $payload);
            $body = $response->json() ?? [];

            Log::info("[ZIMRA] {$label} response", [
                'status' => $response->status(),
                'body' => $body,
            ]);

            return [
                'ok' => $response->successful(),
                'status' => $response->status(),
                'body' => $body,
            ];
        } catch (\Throwable $e) {
            Log::error("[ZIMRA] {$label} HTTP error: " . $e->getMessage());
            return [
                'ok' => false,
                'status' => 0,
                'body' => [
                    'error' => 'http_exception',
                    'message' => $e->getMessage(),
                ],
            ];
        }
    }
}
