<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Order;

class OrderController extends BaseController
{
    protected $orderModel;

    public function __construct()
    {
        $this->orderModel = new Order();
    }

    public function index()
    {
        $orders = $this->orderModel->select('orders.*, users.name as user_name, users.email')
                                   ->join('users', 'users.id = orders.user_id')
                                   ->orderBy('orders.created_at', 'DESC')
                                   ->findAll();

        $data = [
            'title' => 'Manage Orders',
            'orders' => $orders,
        ];

        return view('admin/orders/index', $data);
    }

    public function show($id)
    {
        $order = $this->orderModel->getOrderWithItems($id);

        if (!$order) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title' => 'Order Details',
            'order' => $order,
        ];

        return view('admin/orders/show', $data);
    }

    public function update($id)
    {
        $orderData = [
            'status' => $this->request->getPost('status'),
            'payment_status' => $this->request->getPost('payment_status'),
        ];

        if ($this->orderModel->update($id, $orderData)) {
            return redirect()->back()->with('success', 'Order updated successfully');
        }

        return redirect()->back()->with('error', 'Failed to update order');
    }
}
