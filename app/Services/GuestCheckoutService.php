<?php

namespace App\Services;

use App\Models\OtpCode;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

/**
 * Checkout without a password: the order details wait in the session until the
 * customer proves they own the email address by entering the code sent to it.
 */
class GuestCheckoutService extends BaseService
{
    public const SESSION_KEY = 'pending_checkout';
    public const OTP_TYPE = 'checkout';

    private const WINDOW = 600;          // seconds, same as the code's lifetime
    private const MAX_ATTEMPTS = 5;      // wrong codes per email
    private const MAX_CODES = 4;         // codes per email
    private const MAX_CODES_PER_IP = 15; // codes per visitor, whatever the email

    public function __construct(protected OtpService $otpService) {}

    /**
     * @return bool false when too many codes were requested
     */
    public function sendCode(string $email, string $ip): bool
    {
        $emailKey = 'checkout-code:' . $email;
        $ipKey = 'checkout-code-ip:' . $ip;

        if (RateLimiter::tooManyAttempts($emailKey, self::MAX_CODES) || RateLimiter::tooManyAttempts($ipKey, self::MAX_CODES_PER_IP)) {
            return false;
        }

        RateLimiter::hit($emailKey, self::WINDOW);
        RateLimiter::hit($ipKey, self::WINDOW);
        $this->otpService->generateForEmail($email, self::OTP_TYPE);

        return true;
    }

    public function tooManyAttempts(string $email): bool
    {
        return RateLimiter::tooManyAttempts('checkout-verify:' . $email, self::MAX_ATTEMPTS);
    }

    public function verifyCode(string $email, string $code): bool
    {
        // Counted per email rather than per session, so opening new sessions gives no extra guesses.
        $key = 'checkout-verify:' . $email;
        RateLimiter::hit($key, self::WINDOW);

        if (!$this->otpService->verifyForEmail($email, $code, self::OTP_TYPE)) {
            return false;
        }

        RateLimiter::clear($key);

        return true;
    }

    /**
     * The account for an email whose owner has just entered the code.
     * Returns null if that account may not check out this way.
     */
    public function accountFor(string $email, array $details): ?User
    {
        $user = User::where('email', $email)->first();

        if (!$user) {
            $user = new User([
                'name' => trim($details['first_name'] . ' ' . $details['last_name']),
                'email' => $email,
                'password' => Str::random(64),
            ]);
            $user->forceFill(['has_password' => false, 'email_verified_at' => now()])->save();

            return $user;
        }

        if ($user->is_admin || !$user->is_active) {
            return null;
        }

        if (!$user->email_verified_at) {
            if (!$this->emailWasConfirmedBefore($email)) {
                $this->revokeAccess($user);
            }
            $user->forceFill(['email_verified_at' => now()])->save();
        }

        return $user;
    }

    private function emailWasConfirmedBefore(string $email): bool
    {
        return OtpCode::where('email', $email)
            ->whereIn('type', ['registration', 'login'])
            ->where('used', true)
            ->exists();
    }

    /**
     * Sign-up accepts an address before it is confirmed, so whoever chose this
     * password may not own the mailbox. Without this they could sign in later
     * and read the real owner's orders and address.
     */
    private function revokeAccess(User $user): void
    {
        $user->forceFill([
            'password' => Str::random(64),
            'has_password' => false,
            'remember_token' => null,
        ])->saveQuietly(); // skip the "a password was chosen" hook on User

        if (config('session.driver') === 'database') {
            DB::table(config('session.table', 'sessions'))->where('user_id', $user->id)->delete();
        }
    }
}
