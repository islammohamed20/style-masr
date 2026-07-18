<?php

namespace App\Services\Payment;

interface PaymentGatewayInterface
{
    public function initiatePayment(array $orderData): array;
    public function verifyPayment(array $paymentData): array;
    public function refundPayment(string $transactionId, float $amount): array;
}