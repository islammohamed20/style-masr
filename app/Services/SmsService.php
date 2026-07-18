<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class SmsService
{
    /**
     * Send SMS message
     */
    public function send(string $phone, string $message): bool
    {
        try {
            $provider = config('sms.provider', 'log');

            switch ($provider) {
                case 'twilio':
                    return $this->sendViaTwilio($phone, $message);
                case 'vonage':
                    return $this->sendViaVonage($phone, $message);
                case 'log':
                default:
                    return $this->sendViaLog($phone, $message);
            }
        } catch (\Exception $e) {
            Log::error('SMS sending failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send SMS via Twilio
     */
    protected function sendViaTwilio(string $phone, string $message): bool
    {
        $sid = config('sms.twilio.sid');
        $token = config('sms.twilio.token');
        $from = config('sms.twilio.from');

        if (!$sid || !$token || !$from) {
            Log::warning('Twilio credentials not configured, falling back to log');
            return $this->sendViaLog($phone, $message);
        }

        try {
            $twilio = new \Twilio\Rest\Client($sid, $token);
            $twilio->messages->create(
                $phone,
                [
                    'from' => $from,
                    'body' => $message,
                ]
            );
            return true;
        } catch (\Exception $e) {
            Log::error('Twilio SMS failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send SMS via Vonage (formerly Nexmo)
     */
    protected function sendViaVonage(string $phone, string $message): bool
    {
        $apiKey = config('sms.vonage.api_key');
        $apiSecret = config('sms.vonage.api_secret');
        $from = config('sms.vonage.from');

        if (!$apiKey || !$apiSecret || !$from) {
            Log::warning('Vonage credentials not configured, falling back to log');
            return $this->sendViaLog($phone, $message);
        }

        try {
            $client = new \Vonage\Client(new \Vonage\Client\Credentials\Basic($apiKey, $apiSecret));
            $client->sms()->send(
                new \Vonage\SMS\Message\SMS($phone, $from, $message)
            );
            return true;
        } catch (\Exception $e) {
            Log::error('Vonage SMS failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send SMS via Log (for development/testing)
     */
    protected function sendViaLog(string $phone, string $message): bool
    {
        Log::info("SMS to {$phone}: {$message}");
        return true;
    }
}
