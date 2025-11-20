<?php

namespace App\Services;

use CodeIgniter\Email\Email;

class EmailService
{
    protected $email;

    public function __construct()
    {
        $this->email = \Config\Services::email();
    }

    /**
     * Send order confirmation email
     */
    public function sendOrderConfirmation($order, $items)
    {
        $this->email->setFrom(getenv('MAIL_FROM_ADDRESS'), getenv('MAIL_FROM_NAME'));
        $this->email->setTo($order['billing_email']);
        $this->email->setSubject('Order Confirmation - ' . $order['order_number']);

        $message = $this->buildOrderConfirmationEmail($order, $items);
        $this->email->setMessage($message);

        if ($this->email->send()) {
            return true;
        }

        log_message('error', 'Failed to send order confirmation email: ' . $this->email->printDebugger());
        return false;
    }

    /**
     * Send order status update email
     */
    public function sendOrderStatusUpdate($order)
    {
        $this->email->setFrom(getenv('MAIL_FROM_ADDRESS'), getenv('MAIL_FROM_NAME'));
        $this->email->setTo($order['billing_email']);
        $this->email->setSubject('Order Status Update - ' . $order['order_number']);

        $message = $this->buildOrderStatusEmail($order);
        $this->email->setMessage($message);

        if ($this->email->send()) {
            return true;
        }

        log_message('error', 'Failed to send order status email: ' . $this->email->printDebugger());
        return false;
    }

    /**
     * Send shipping notification email
     */
    public function sendShippingNotification($order, $trackingNumber = null)
    {
        $this->email->setFrom(getenv('MAIL_FROM_ADDRESS'), getenv('MAIL_FROM_NAME'));
        $this->email->setTo($order['billing_email']);
        $this->email->setSubject('Your Order Has Been Shipped - ' . $order['order_number']);

        $message = $this->buildShippingEmail($order, $trackingNumber);
        $this->email->setMessage($message);

        if ($this->email->send()) {
            return true;
        }

        log_message('error', 'Failed to send shipping email: ' . $this->email->printDebugger());
        return false;
    }

    /**
     * Send delivery confirmation email
     */
    public function sendDeliveryConfirmation($order)
    {
        $this->email->setFrom(getenv('MAIL_FROM_ADDRESS'), getenv('MAIL_FROM_NAME'));
        $this->email->setTo($order['billing_email']);
        $this->email->setSubject('Order Delivered - ' . $order['order_number']);

        $message = $this->buildDeliveryEmail($order);
        $this->email->setMessage($message);

        if ($this->email->send()) {
            return true;
        }

        log_message('error', 'Failed to send delivery email: ' . $this->email->printDebugger());
        return false;
    }

    /**
     * Build order confirmation email HTML
     */
    private function buildOrderConfirmationEmail($order, $items)
    {
        $html = '
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; }
                .container { max-width: 600px; margin: 0 auto; }
                .header { background-color: #007bff; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; }
                .order-details { background-color: #f8f9fa; padding: 15px; margin: 15px 0; border-radius: 5px; }
                .items-table { width: 100%; border-collapse: collapse; margin: 15px 0; }
                .items-table th, .items-table td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
                .items-table th { background-color: #f8f9fa; }
                .total { font-size: 18px; font-weight: bold; text-align: right; margin-top: 15px; }
                .footer { background-color: #f8f9fa; padding: 15px; text-align: center; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h1>Order Confirmation</h1>
                </div>
                <div class="content">
                    <p>Dear ' . $order['billing_name'] . ',</p>
                    <p>Thank you for your order! We are pleased to confirm that your order has been received.</p>
                    
                    <div class="order-details">
                        <h3>Order Details</h3>
                        <p><strong>Order Number:</strong> ' . $order['order_number'] . '</p>
                        <p><strong>Order Date:</strong> ' . date('M d, Y H:i', strtotime($order['created_at'])) . '</p>
                        <p><strong>Order Status:</strong> ' . ucfirst($order['status']) . '</p>
                    </div>

                    <h3>Items Ordered</h3>
                    <table class="items-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>';

        foreach ($items as $item) {
            $html .= '
                            <tr>
                                <td>' . $item['product_name'] . '</td>
                                <td>' . $item['quantity'] . '</td>
                                <td>$' . number_format($item['product_price'], 2) . '</td>
                                <td>$' . number_format($item['subtotal'], 2) . '</td>
                            </tr>';
        }

        $html .= '
                        </tbody>
                    </table>

                    <div class="total">
                        Total Amount: $' . number_format($order['total_amount'], 2) . '
                    </div>

                    <div class="order-details">
                        <h3>Shipping Address</h3>
                        <p>' . $order['shipping_name'] . '</p>
                        <p>' . $order['shipping_address'] . '</p>
                        <p>' . $order['shipping_city'] . ', ' . $order['shipping_state'] . ' ' . $order['shipping_zip'] . '</p>
                    </div>

                    <p>We will notify you once your order has been shipped. You can track your order using the order number above.</p>
                    <p>If you have any questions, please contact our customer support team.</p>
                </div>
                <div class="footer">
                    <p>&copy; 2025 Ecommerce Store. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>';

        return $html;
    }

    /**
     * Build order status update email HTML
     */
    private function buildOrderStatusEmail($order)
    {
        $statusMessages = [
            'pending' => 'Your order is being processed',
            'confirmed' => 'Your order has been confirmed',
            'shipped' => 'Your order has been shipped',
            'delivered' => 'Your order has been delivered',
            'cancelled' => 'Your order has been cancelled'
        ];

        $html = '
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; }
                .container { max-width: 600px; margin: 0 auto; }
                .header { background-color: #007bff; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; }
                .status-box { background-color: #f8f9fa; padding: 15px; margin: 15px 0; border-radius: 5px; }
                .footer { background-color: #f8f9fa; padding: 15px; text-align: center; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h1>Order Status Update</h1>
                </div>
                <div class="content">
                    <p>Dear ' . $order['billing_name'] . ',</p>
                    
                    <div class="status-box">
                        <h3>Order Status: ' . ucfirst($order['status']) . '</h3>
                        <p>' . $statusMessages[$order['status']] . '</p>
                        <p><strong>Order Number:</strong> ' . $order['order_number'] . '</p>
                        <p><strong>Updated At:</strong> ' . date('M d, Y H:i', strtotime($order['updated_at'])) . '</p>
                    </div>

                    <p>Thank you for shopping with us!</p>
                </div>
                <div class="footer">
                    <p>&copy; 2025 Ecommerce Store. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>';

        return $html;
    }

    /**
     * Build shipping notification email HTML
     */
    private function buildShippingEmail($order, $trackingNumber = null)
    {
        $html = '
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; }
                .container { max-width: 600px; margin: 0 auto; }
                .header { background-color: #28a745; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; }
                .shipping-box { background-color: #f8f9fa; padding: 15px; margin: 15px 0; border-radius: 5px; }
                .footer { background-color: #f8f9fa; padding: 15px; text-align: center; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h1>Your Order Has Been Shipped!</h1>
                </div>
                <div class="content">
                    <p>Dear ' . $order['billing_name'] . ',</p>
                    <p>Great news! Your order has been shipped and is on its way to you.</p>
                    
                    <div class="shipping-box">
                        <h3>Shipping Details</h3>
                        <p><strong>Order Number:</strong> ' . $order['order_number'] . '</p>';

        if ($trackingNumber) {
            $html .= '<p><strong>Tracking Number:</strong> ' . $trackingNumber . '</p>';
        }

        $html .= '
                        <p><strong>Shipping Address:</strong></p>
                        <p>' . $order['shipping_name'] . '</p>
                        <p>' . $order['shipping_address'] . '</p>
                        <p>' . $order['shipping_city'] . ', ' . $order['shipping_state'] . ' ' . $order['shipping_zip'] . '</p>
                    </div>

                    <p>You can track your shipment using the tracking number above. We will notify you once your order has been delivered.</p>
                </div>
                <div class="footer">
                    <p>&copy; 2025 Ecommerce Store. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>';

        return $html;
    }

    /**
     * Build delivery confirmation email HTML
     */
    private function buildDeliveryEmail($order)
    {
        $html = '
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; }
                .container { max-width: 600px; margin: 0 auto; }
                .header { background-color: #28a745; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; }
                .delivery-box { background-color: #f8f9fa; padding: 15px; margin: 15px 0; border-radius: 5px; }
                .footer { background-color: #f8f9fa; padding: 15px; text-align: center; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h1>Your Order Has Been Delivered!</h1>
                </div>
                <div class="content">
                    <p>Dear ' . $order['billing_name'] . ',</p>
                    <p>Your order has been successfully delivered!</p>
                    
                    <div class="delivery-box">
                        <h3>Delivery Confirmation</h3>
                        <p><strong>Order Number:</strong> ' . $order['order_number'] . '</p>
                        <p><strong>Delivered At:</strong> ' . date('M d, Y H:i', strtotime($order['updated_at'])) . '</p>
                    </div>

                    <p>Thank you for shopping with us! We hope you are satisfied with your purchase. If you have any feedback or concerns, please don\'t hesitate to contact us.</p>
                </div>
                <div class="footer">
                    <p>&copy; 2025 Ecommerce Store. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>';

        return $html;
    }
}
