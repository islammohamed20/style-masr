<?php

namespace App\Jobs;

use App\Mail\OtpMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendOtpEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public string $email,
        public string $otp,
        public string $type = 'registration',
    ) {}

    public function handle(): void
    {
        try {
            Mail::to($this->email)->send(new OtpMail($this->otp, $this->type));
        } catch (\Throwable $e) {
            Log::error('Failed to send OTP email', [
                'email' => $this->email,
                'type' => $this->type,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
