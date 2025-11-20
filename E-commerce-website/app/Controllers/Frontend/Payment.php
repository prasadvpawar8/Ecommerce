<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;
use App\Models\Order;
use App\Services\PaymentService;
use App\Services\EmailService;

class Payment extends BaseController
{
    protected $orderModel;
    protected $paymentService;
    protected $emailService;

    public function __construct()
    {
        $this->orderModel = new Order();
        $this->paymentService = new PaymentService();
        $this->emailService = new EmailService();
    }

    public function razorpay()
    {
        $orderId = $this->request->getVar('order_id');
        $order = $this->orderModel->find($orderId);

        if (!$order || $order['user_id'] != session()->get('user_id')) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Order not found']);
        }

        $paymentData = $this->paymentService->processRazorpayPayment(
            $orderId,
            $order['total_amount'],
            $order['billing_email'],
            $order['billing_phone']
        );

        if (!$paymentData['success']) {
            return $this->response->setStatusCode(400)->setJSON($paymentData);
        }

        return $this->response->setJSON($paymentData);
    }

    public function verifyRazorpay()
    {
        $razorpayPaymentId = $this->request->getPost('razorpay_payment_id');
        $razorpayOrderId = $this->request->getPost('razorpay_order_id');
        $razorpaySignature = $this->request->getPost('razorpay_signature');
        $orderId = $this->request->getPost('order_id');

        $verification = $this->paymentService->verifyRazorpayPayment(
            $razorpayPaymentId,
            $razorpayOrderId,
            $razorpaySignature
        );

        if ($verification['success']) {
            // Update order payment status
            $this->orderModel->update($orderId, [
                'payment_status' => 'completed',
                'transaction_id' => $razorpayPaymentId,
                'status' => 'confirmed'
            ]);

            // Send confirmation email
            $order = $this->orderModel->getOrderWithItems($orderId);
            $this->emailService->sendOrderConfirmation($order, $order['items']);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Payment verified successfully',
                'redirect' => base_url('checkout/success?order_id=' . $orderId)
            ]);
        }

        return $this->response->setStatusCode(400)->setJSON($verification);
    }

    public function paypal()
    {
        $orderId = $this->request->getVar('order_id');
        $order = $this->orderModel->find($orderId);

        if (!$order || $order['user_id'] != session()->get('user_id')) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Order not found']);
        }

        $paymentData = $this->paymentService->processPayPalPayment(
            $orderId,
            $order['total_amount'],
            $order['billing_email']
        );

        if (!$paymentData['success']) {
            return $this->response->setStatusCode(400)->setJSON($paymentData);
        }

        return $this->response->setJSON($paymentData);
    }
}
