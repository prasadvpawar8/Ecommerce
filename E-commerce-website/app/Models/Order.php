<?php

namespace App\Models;

use CodeIgniter\Model;

class Order extends Model
{
    protected string $table = 'orders';
    protected string $primaryKey = 'id';
    protected bool $useAutoIncrement = true;
    protected string $returnType = 'array';
    protected array $allowedFields = ['user_id', 'order_number', 'total_amount', 'shipping_amount', 'tax_amount', 'discount_amount', 'status', 'payment_status', 'payment_method', 'transaction_id', 'billing_name', 'billing_email', 'billing_phone', 'billing_address', 'billing_city', 'billing_state', 'billing_zip', 'shipping_name', 'shipping_address', 'shipping_city', 'shipping_state', 'shipping_zip', 'notes'];
    protected bool $useTimestamps = true;
    protected string $createdField = 'created_at';
    protected string $updatedField = 'updated_at';

    public function getUserOrders($userId)
    {
        return $this->where('user_id', $userId)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

    public function getOrderWithItems($orderId)
    {
        $order = $this->find($orderId);
        if ($order) {
            $orderItemModel = new OrderItem();
            $order['items'] = $orderItemModel->where('order_id', $orderId)->findAll();
        }
        return $order;
    }

    public function generateOrderNumber()
    {
        return 'ORD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
    }
}
