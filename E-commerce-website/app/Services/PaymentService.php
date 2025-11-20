<?php

namespace App\Services;

class PaymentService
{
    /**
     * Process payment with Razorpay
     */
    public function processRazorpayPayment($orderId, $amount, $email, $phone)
    {
        // Razorpay API credentials (set in .env)
        $razorpayKey = getenv('RAZORPAY_KEY_ID');
        $razorpaySecret = getenv('RAZORPAY_KEY_SECRET');

        if (!$razorpayKey || !$razorpaySecret) {
            return [
                'success' => false,
                'message' => 'Razorpay credentials not configured'
            ];
        }

        // Create Razorpay order
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://api.razorpay.com/v1/orders');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
            'amount' => $amount * 100, // Amount in paise
            'currency' => 'INR',
            'receipt' => 'order_' . $orderId,
            'notes' => [
                'order_id' => $orderId
            ]
        ]));
        curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
        curl_setopt($ch, CURLOPT_USERPWD, $razorpayKey . ':' . $razorpaySecret);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);

        $response = curl_exec($ch);
        curl_close($ch);

        $razorpayOrder = json_decode($response, true);

        if (isset($razorpayOrder['id'])) {
            return [
                'success' => true,
                'razorpay_order_id' => $razorpayOrder['id'],
                'razorpay_key' => $razorpayKey,
                'amount' => $amount * 100,
                'email' => $email,
                'phone' => $phone
            ];
        }

        return [
            'success' => false,
            'message' => 'Failed to create Razorpay order'
        ];
    }

    /**
     * Verify Razorpay payment
     */
    public function verifyRazorpayPayment($razorpayPaymentId, $razorpayOrderId, $razorpaySignature)
    {
        $razorpaySecret = getenv('RAZORPAY_KEY_SECRET');

        $expectedSignature = hash_hmac('sha256', $razorpayOrderId . '|' . $razorpayPaymentId, $razorpaySecret);

        if ($expectedSignature === $razorpaySignature) {
            return [
                'success' => true,
                'message' => 'Payment verified successfully'
            ];
        }

        return [
            'success' => false,
            'message' => 'Payment verification failed'
        ];
    }

    /**
     * Process payment with PayPal
     */
    public function processPayPalPayment($orderId, $amount, $email)
    {
        $paypalClientId = getenv('PAYPAL_CLIENT_ID');
        $paypalSecret = getenv('PAYPAL_SECRET');

        if (!$paypalClientId || !$paypalSecret) {
            return [
                'success' => false,
                'message' => 'PayPal credentials not configured'
            ];
        }

        // Get PayPal access token
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://api.sandbox.paypal.com/v1/oauth2/token');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, 'grant_type=client_credentials');
        curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
        curl_setopt($ch, CURLOPT_USERPWD, $paypalClientId . ':' . $paypalSecret);

        $response = curl_exec($ch);
        curl_close($ch);

        $tokenData = json_decode($response, true);

        if (isset($tokenData['access_token'])) {
            return [
                'success' => true,
                'access_token' => $tokenData['access_token'],
                'amount' => $amount,
                'email' => $email
            ];
        }

        return [
            'success' => false,
            'message' => 'Failed to get PayPal access token'
        ];
    }
}
