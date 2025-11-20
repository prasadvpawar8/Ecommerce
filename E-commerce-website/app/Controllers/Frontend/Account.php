<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;
use App\Models\Order;

class Account extends BaseController
{
    protected $orderModel;

    public function __construct()
    {
        $this->orderModel = new Order();
    }

    public function profile()
    {
        $data = [
            'title' => 'My Profile - Ecommerce Store',
            'user' => session()->get(),
        ];

        return view('frontend/account_profile', $data);
    }

    public function orders()
    {
        $userId = session()->get('user_id');
        $orders = $this->orderModel->getUserOrders($userId);

        $data = [
            'title' => 'My Orders - Ecommerce Store',
            'orders' => $orders,
        ];

        return view('frontend/account_orders', $data);
    }

    public function orderDetail($orderId)
    {
        $userId = session()->get('user_id');
        $order = $this->orderModel->getOrderWithItems($orderId);

        if (!$order || $order['user_id'] != $userId) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title' => 'Order Details - Ecommerce Store',
            'order' => $order,
        ];

        return view('frontend/account_order_detail', $data);
    }
}
