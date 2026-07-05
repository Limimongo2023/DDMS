<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RafikiSmsService
{
    public function sendSingleSms($phone, $message)
    {
        try {

            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
                'X-API-Key' => env('RAFIKI_SMS_KEY'),
            ])->post(env('RAFIKI_SMS_URL', 'https://api.rafikisms.com/v1/vendor/send-sms'), [
                'phone'   => $phone,
                'message' => $message,
            ]);

            Log::info('Rafiki SMS Response', [
                'phone'    => $phone,
                'message'  => $message,
                'response' => $response->json(),
            ]);

            return $response->json();

        } catch (\Exception $e) {

            Log::error('Rafiki SMS Error', [
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }
}