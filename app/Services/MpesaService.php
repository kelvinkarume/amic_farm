<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Client\ConnectionException;

class MpesaService
{
    protected $baseUrl;
    protected $consumerKey;
    protected $consumerSecret;
    protected $businessShortCode;
    protected $passkey;
    protected $callbackUrl;

    public function __construct()
    {
        // We'll load these from config/env shortly
        $this->baseUrl = rtrim(
            config('services.mpesa.base_url') ?: (
                app()->environment('production')
                    ? 'https://api.safaricom.co.ke'
                    : 'https://sandbox.safaricom.co.ke'
            ),
            '/'
        );
        $this->consumerKey = config('services.mpesa.consumer_key');
        $this->consumerSecret = config('services.mpesa.consumer_secret');
        $this->businessShortCode = config('services.mpesa.shortcode');
        $this->passkey = config('services.mpesa.passkey');
        $this->callbackUrl = config('services.mpesa.callback_url');
    }

    /**
     * Generate Safaricom API Access Token
     */
    public function getAccessToken()
    {
        if (!$this->consumerKey || !$this->consumerSecret) {
            Log::error('M-Pesa credentials are not configured.');
            return null;
        }

        $url = $this->baseUrl . '/oauth/v1/generate?grant_type=client_credentials';

        try {
            $response = Http::timeout(15)->withBasicAuth($this->consumerKey, $this->consumerSecret)->get($url);
        } catch (ConnectionException $exception) {
            Log::error('M-Pesa access token request could not connect.');
            return null;
        }

        if ($response->failed()) {
            Log::error('M-Pesa access token request failed.', ['status' => $response->status()]);
            return null;
        }

        return $response->json('access_token');
    }

    /**
     * Initiate STK Push
     */
    public function initiateStkPush($phone, $amount, $reference, $description = 'Amic Farm Purchase')
{
    $accessToken = $this->getAccessToken();
    if (!$accessToken) {
        \Log::error('Mpesa STK Push aborted: No Access Token available.');
        return false;
    }

    if (!$this->businessShortCode || !$this->passkey || !$this->callbackUrl) {
        Log::error('M-Pesa STK Push settings are incomplete.');
        return false;
    }

    if (app()->environment('production') &&
        (str_contains($this->baseUrl, 'sandbox') || !str_starts_with($this->callbackUrl, 'https://'))) {
        Log::error('Production M-Pesa requires the live API and an HTTPS callback URL.');
        return false;
    }

    // Clean and normalize Kenyan mobile numbers before sending them to Safaricom.
    $phone = preg_replace('/[\s+()-]/', '', $phone);

    // Convert 07... or 01... to 2547... or 2541...
    if (str_starts_with($phone, '0')) {
        $phone = '254' . substr($phone, 1);
    } 
    // If it starts with 7 or 1 directly (e.g. 712345678), prepend 254
    elseif (preg_match('/^[17]/', $phone)) {
        $phone = '254' . $phone;
    }

    // Final sanity check: M-Pesa phone numbers must be exactly 12 characters (e.g., 254712345678)
    if (!preg_match('/^254[17]\d{8}$/', $phone)) {
        Log::warning('M-Pesa STK Push rejected an invalid phone number.');
        return false;
    }

    $timestamp = now()->format('YmdHis');
    $password = base64_encode($this->businessShortCode . $this->passkey . $timestamp);

    $url = $this->baseUrl . '/mpesa/stkpush/v1/processrequest';

    // 2. Keep the numbers strictly as STRINGS (No (int) casting!)
    $body = [
        'BusinessShortCode' => (string)$this->businessShortCode,
        'Password'          => $password,
        'Timestamp'         => $timestamp,
        'TransactionType'   => 'CustomerPayBillOnline',
        'Amount'            => (string)round($amount),
        'PartyA'            => (string)$phone,
        'PartyB'            => (string)$this->businessShortCode,
        'PhoneNumber'       => (string)$phone,
        'CallBackURL'       => $this->callbackUrl,
        'AccountReference'  => substr($reference, 0, 12), // Safaricom limit
        'TransactionDesc'   => substr($description, 0, 20)
    ];

    try {
        $response = Http::timeout(20)->withToken($accessToken)
                        ->acceptJson()
                        ->post($url, $body);
    } catch (ConnectionException $exception) {
        Log::error('M-Pesa STK Push request could not connect.');
        return false;
    }

    if ($response->failed()) {
        Log::error('M-Pesa STK Push request failed.', ['status' => $response->status()]);
        return false;
    }

    return $response->json();
}

    /** Confirm an STK result directly with Daraja before trusting its callback. */
    public function queryStkPush(string $checkoutRequestId): ?array
    {
        if (!$this->businessShortCode || !$this->passkey) {
            Log::error('M-Pesa STK query settings are incomplete.');
            return null;
        }

        $accessToken = $this->getAccessToken();
        if (!$accessToken) {
            return null;
        }

        $timestamp = now()->format('YmdHis');
        $body = [
            'BusinessShortCode' => (string) $this->businessShortCode,
            'Password' => base64_encode($this->businessShortCode . $this->passkey . $timestamp),
            'Timestamp' => $timestamp,
            'CheckoutRequestID' => $checkoutRequestId,
        ];

        try {
            $response = Http::timeout(15)->withToken($accessToken)->acceptJson()->post(
                $this->baseUrl . '/mpesa/stkpushquery/v1/query',
                $body,
            );
        } catch (ConnectionException $exception) {
            Log::warning('M-Pesa STK query could not connect.');
            return null;
        }

        if ($response->failed()) {
            Log::warning('M-Pesa STK query failed.', ['status' => $response->status()]);
            return null;
        }

        return $response->json();
    }
}
