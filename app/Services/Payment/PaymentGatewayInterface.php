<?php

namespace App\Services\Payment;

interface PaymentGatewayInterface
{
    /**
     * Why this gateway can't take a payment right now, or null if it can. The reasons are
     * explained to the admin in Admin\SettingsController.
     */
    public function unavailableReason(bool $forAdmin = false): ?string;

    public function initiatePayment(array $orderData): array;
    public function verifyPayment(array $paymentData): array;
    public function refundPayment(string $transactionId, float $amount): array;
}