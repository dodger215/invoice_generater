<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MobilePaymentService
{
    protected $secretKey;
    protected $baseUrl = 'https://api.paystack.co';

    public function __construct()
    {
        $this->secretKey = config('services.gateway.secret_key');
    }

    /**
     * Charge Mobile Money directly (Ghana).
     * 
     * @param float $amount Amount in GHS
     * @param string $phone Customer phone number
     * @param string $provider Provider (mtn, vod, tgo)
     * @param string $reference Unique reference
     * @return array|null
     */
    public function chargeMobileMoney($amount, $phone, $provider, $reference)
    {
        try {
            $response = Http::withToken($this->secretKey)
                ->post("{$this->baseUrl}/charge", [
                    'amount' => $amount * 100,
                    'email' => 'no-reply@' . parse_url(config('app.url'), PHP_URL_HOST),
                    'currency' => 'GHS',
                    'reference' => $reference,
                    'mobile_money' => [
                        'phone' => $phone,
                        'provider' => $provider,
                    ]
                ]);

            if ($response->successful()) {
                return $response->json()['data'];
            }

            Log::error('MoMo Charge failed', ['response' => $response->json()]);
            return null;
        } catch (\Exception $e) {
            Log::error('MoMo Charge error', ['message' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Initialize a transaction (Standard Redirect).
     * 
     * @param float $amount Amount in GHS
     * @param string $reference Unique reference
     * @param array $metadata Extra data
     * @return array|null
     */
    public function initializeTransaction($amount, $reference, $metadata = [])
    {
        try {
            $response = Http::withToken($this->secretKey)
                ->post("{$this->baseUrl}/transaction/initialize", [
                    'amount' => $amount * 100, // Convert GHS to Pesewas
                    'email' => 'no-reply@' . parse_url(config('app.url'), PHP_URL_HOST), // System placeholder to avoid Paystack sending receipt
                    'reference' => $reference,
                    'currency' => config('services.gateway.currency', 'GHS'),
                    'metadata' => $metadata,
                    'channels' => ['mobile_money', 'card'],
                    'callback_url' => route('payment.callback'),
                ]);

            if ($response->successful()) {
                return $response->json()['data'];
            }

            Log::error('Payment initialization failed', ['response' => $response->json()]);
            return null;
        } catch (\Exception $e) {
            Log::error('Payment initialization error', ['message' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Verify a transaction.
     * 
     * @param string $reference
     * @return array|null
     */
    public function verifyTransaction($reference)
    {
        try {
            $response = Http::withToken($this->secretKey)
                ->get("{$this->baseUrl}/transaction/verify/" . rawurlencode($reference));

            if ($response->successful()) {
                return $response->json()['data'];
            }

            Log::error('Payment verification failed', ['reference' => $reference, 'response' => $response->json()]);
            return null;
        } catch (\Exception $e) {
            Log::error('Payment verification error', ['message' => $e->getMessage()]);
            return null;
        }
    }
}
