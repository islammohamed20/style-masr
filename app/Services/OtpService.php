<?php

namespace App\Services;

use App\Jobs\SendOtpEmail;
use App\Models\OtpCode;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class OtpService
{
    /**
     * Generate and send OTP code
     */
    public function generate(string $phone, string $type = 'registration'): string
    {
        // Delete any existing unused OTP codes for this phone
        OtpCode::where('phone', $phone)
            ->where('type', $type)
            ->where('used', false)
            ->where('expires_at', '>', Carbon::now())
            ->delete();

        // Generate 6-digit OTP
        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Store OTP code
        OtpCode::create([
            'phone' => $phone,
            'code' => $code,
            'type' => $type,
            'expires_at' => Carbon::now()->addMinutes(10),
            'used' => false,
        ]);

        // Send OTP via SMS
        $this->sendOtpSms($phone, $code);

        // Send OTP via WhatsApp
        $this->sendOtpWhatsApp($phone, $code, $type);

        return $code;
    }

    /**
     * Verify OTP code
     */
    public function verify(string $phone, string $code, string $type = 'registration'): bool
    {
        $otp = OtpCode::where('phone', $phone)
            ->where('code', $code)
            ->where('type', $type)
            ->where('used', false)
            ->where('expires_at', '>', Carbon::now())
            ->first();

        if (!$otp) {
            return false;
        }

        // Mark as used
        $otp->update(['used' => true]);

        return true;
    }

    /**
     * Send OTP via SMS
     */
    protected function sendOtpSms(string $phone, string $code): void
    {
        $message = "رمز التحقق الخاص بك هو: {$code}";

        $smsService = app(SmsService::class);
        $smsService->send($phone, $message);
    }

    protected function sendOtpWhatsApp(string $phone, string $code, string $type): void
    {
        try {
            $event = $type === 'login' ? 'otp.login' : 'otp.registration';
            app(WhatsAppService::class)->sendByEvent($event, $phone, [
                'code' => $code,
            ]);
        } catch (\Throwable $e) {
            Log::channel('whatsapp')->warning('Failed to send OTP via WhatsApp', [
                'phone' => $phone,
                'type' => $type,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Get remaining time for OTP
     */
    public function getRemainingTime(string $phone, string $type = 'registration'): ?int
    {
        $otp = OtpCode::where('phone', $phone)
            ->where('type', $type)
            ->where('used', false)
            ->where('expires_at', '>', Carbon::now())
            ->latest()
            ->first();

        if (!$otp) {
            return null;
        }

        return Carbon::now()->diffInSeconds($otp->expires_at);
    }

    /**
     * Generate and send OTP code via email
     */
    public function generateForEmail(string $email, string $type = 'registration'): string
    {
        OtpCode::where('email', $email)
            ->where('type', $type)
            ->where('used', false)
            ->where('expires_at', '>', Carbon::now())
            ->delete();

        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        OtpCode::create([
            'email' => $email,
            'code' => $code,
            'type' => $type,
            'expires_at' => Carbon::now()->addMinutes(10),
            'used' => false,
        ]);

        try {
            SendOtpEmail::dispatch($email, $code, $type)->afterResponse();
        } catch (\Throwable $e) {
            Log::error('Failed to dispatch OTP email', [
                'email' => $email,
                'type' => $type,
                'error' => $e->getMessage(),
            ]);
        }

        return $code;
    }

    /**
     * Verify OTP code for email
     */
    public function verifyForEmail(string $email, string $code, string $type = 'registration'): bool
    {
        $otp = OtpCode::where('email', $email)
            ->where('code', $code)
            ->where('type', $type)
            ->where('used', false)
            ->where('expires_at', '>', Carbon::now())
            ->first();

        if (!$otp) {
            return false;
        }

        $otp->update(['used' => true]);

        return true;
    }

    /**
     * Get remaining time for email OTP
     */
    public function getRemainingTimeForEmail(string $email, string $type = 'registration'): ?int
    {
        $otp = OtpCode::where('email', $email)
            ->where('type', $type)
            ->where('used', false)
            ->where('expires_at', '>', Carbon::now())
            ->latest()
            ->first();

        if (!$otp) {
            return null;
        }

        return Carbon::now()->diffInSeconds($otp->expires_at);
    }
}
