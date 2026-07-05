<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsService
{
    /**
     * Send SMS using RafikiSMS API
     *
     * @param string $phone
     * @param string $message
     * @return array
     */
    public function send(string $phone, string $message): array
    {
        try {

            $config = config('sms.drivers.rafikisms');

            $response = Http::withHeaders([
                'X-API-Key'    => $config['api_key'],
                'Content-Type' => 'application/json',
                'Accept'       => 'application/json',
            ])->post($config['url'], [

                'phone' => $this->formatPhoneNumber($phone),

                'message' => $message,

                'source_address' => $config['sender'],

            ]);

            if ($response->successful()) {

                Log::info('SMS sent successfully', [
                    'phone' => $phone,
                    'response' => $response->json(),
                ]);

                return [
                    'success' => true,
                    'message' => 'SMS sent successfully.',
                    'data' => $response->json(),
                ];
            }

            Log::error('SMS sending failed', [
                'phone' => $phone,
                'status' => $response->status(),
                'response' => $response->body(),
            ]);

            return [
                'success' => false,
                'message' => 'Failed to send SMS.',
                'data' => $response->json(),
            ];

        } catch (\Exception $e) {

            Log::error('SMS Exception', [
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'message' => $e->getMessage(),
                'data' => [],
            ];
        }
    }


    private function formatPhoneNumber(string $phone): string
    {
        $phone = preg_replace('/\D/', '', $phone);

        if (str_starts_with($phone, '0')) {
            $phone = '255' . substr($phone, 1);
        }

        if (str_starts_with($phone, '255')) {
            return $phone;
        }

        return $phone;
    }
}