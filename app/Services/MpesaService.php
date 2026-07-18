<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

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
        $this->baseUrl = config('services.mpesa.base_url', 'https://sandbox.safaricom.co.ke');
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
        $url = $this->baseUrl . '/oauth/v1/generate?grant_type=client_credentials';
        
        $response = Http::withBasicAuth($this->consumerKey, $this->consumerSecret)->get($url);

        if ($response->failed()) {
            Log::error('Mpesa Access Token Generation Failed: ' . $response->body());
            return null;
        }

        return $response->json()['access_token'];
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

    // 1. Clean up the phone number format
    $phone = str_replace([' ', '-', '+'], '', $phone);

    // Convert 07... or 01... to 2547... or 2541...
    if (str_starts_with($phone, '0')) {
        $phone = '254' . substr($phone, 1);
    } 
    // If it starts with 7 or 1 directly (e.g. 712345678), prepend 254
    elseif (str_starts_with($phone, '7') || str_starts_with($phone, '1')) {
        $phone = '254' . $phone;
    }

    // Final sanity check: M-Pesa phone numbers must be exactly 12 characters (e.g., 254712345678)
    if (strlen($phone) !== 12) {
        \Log::error('Mpesa STK Push aborted: Cleaned phone number is not 12 digits: ' . $phone);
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

    \Log::info('Sending STK Push payload: ', $body);

    $response = Http::withToken($accessToken)
                    ->acceptJson()
                    ->post($url, $body);

    if ($response->failed()) {
        \Log::error('Mpesa STK Push API Failed response: ' . $response->body());
        return false;
    }

    return $response->json();
}
}