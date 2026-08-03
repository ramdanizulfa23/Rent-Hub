<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TwilioService
{
    protected string $accountSid;
    protected string $authToken;
    protected string $from;

    public function __construct()
    {
        $this->accountSid = config('services.twilio.account_sid') ?: env('TWILIO_ACCOUNT_SID', '');
        $this->authToken = config('services.twilio.auth_token') ?: env('TWILIO_AUTH_TOKEN', '');
        $this->from = config('services.twilio.whatsapp_from') ?: env('TWILIO_WHATSAPP_FROM', '');
    }

    /**
     * Send a WhatsApp message using Twilio HTTP API (no SDK).
     * To and from should be E.164 numbers (e.g. +6281234...).
     * The service prefixes 'whatsapp:' automatically.
     *
     * Returns true on success, false on failure.
     */
    public function sendWhatsApp(string $to, string $body): bool
    {
        if (empty($this->accountSid) || empty($this->authToken) || empty($this->from)) {
            Log::warning('TwilioService: credentials not configured.');
            return false;
        }

        $to = preg_replace('/[^+0-9]/', '', $to);
        if (empty($to)) {
            Log::warning('TwilioService: invalid recipient phone.');
            return false;
        }

        $url = "https://api.twilio.com/2010-04-01/Accounts/{$this->accountSid}/Messages.json";

        try {
            $response = Http::withBasicAuth($this->accountSid, $this->authToken)
                ->asForm()
                ->post($url, [
                    'From' => 'whatsapp:' . $this->from,
                    'To' => 'whatsapp:' . $to,
                    'Body' => $body,
                ]);

            if ($response->successful()) {
                return true;
            }

            Log::error('TwilioService: failed to send message', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
        } catch (\Exception $e) {
            Log::error('TwilioService exception: ' . $e->getMessage());
        }

        return false;
    }
}
