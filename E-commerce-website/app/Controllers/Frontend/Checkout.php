<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;
use App\Models\Cart as CartModel;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;

class Checkout extends BaseController
{
    protected $cartModel;
    protected $orderModel;
    protected $orderItemModel;
    protected $productModel;

    public function __construct()
    {
        $this->cartModel = new CartModel();
        $this->orderModel = new Order();
        $this->orderItemModel = new OrderItem();
        $this->productModel = new Product();
    }

    public function index()
    {
        $userId = session()->get('user_id');
        $cartItems = $this->cartModel->getUserCart($userId);

        if (empty($cartItems)) {
            return redirect()->to('/cart')->with('error', 'Your cart is empty');
        }

        $total = $this->cartModel->getCartTotal($userId);

        $data = [
            'title' => 'Checkout - Ecommerce Store',
            'cart_items' => $cartItems,
            'total' => $total,
            'user' => session()->get(),
        ];

        return view('frontend/checkout', $data);
    }

    public function process()
    {
        $userId = session()->get('user_id');
        $cartItems = $this->cartModel->getUserCart($userId);

        if (empty($cartItems)) {
            return redirect()->to('/cart')->with('error', 'Your cart is empty');
        }

        $orderData = [
            'user_id' => $userId,
            'order_number' => $this->orderModel->generateOrderNumber(),
            'total_amount' => $this->cartModel->getCartTotal($userId),
            'shipping_amount' => 0,
            'tax_amount' => 0,
            'discount_amount' => 0,
            'status' => 'pending',
            'payment_status' => 'pending',
            'payment_method' => $this->request->getPost('payment_method'),
            'billing_name' => $this->request->getPost('billing_name'),
            'billing_email' => $this->request->getPost('billing_email'),
            'billing_phone' => $this->request->getPost('billing_phone'),
            'billing_address' => $this->request->getPost('billing_address'),
            'billing_city' => $this->request->getPost('billing_city'),
            'billing_state' => $this->request->getPost('billing_state'),
            'billing_zip' => $this->request->getPost('billing_zip'),
            'shipping_name' => $this->request->getPost('shipping_name'),
            'shipping_address' => $this->request->getPost('shipping_address'),
            'shipping_city' => $this->request->getPost('shipping_city'),
            'shipping_state' => $this->request->getPost('shipping_state'),
            'shipping_zip' => $this->request->getPost('shipping_zip'),
        ];

        $orderId = $this->orderModel->insert($orderData);

        foreach ($cartItems as $item) {
            $this->orderItemModel->insert([
                'order_id' => $orderId,
                'product_id' => $item['product_id'],
                'product_name' => $item['name'],
                'product_price' => $item['discount_price'] ?? $item['price'],
                'quantity' => $item['quantity'],
                'subtotal' => ($item['discount_price'] ?? $item['price']) * $item['quantity'],
            ]);
        }

        $this->cartModel->clearCart($userId);

        return redirect()->to('/checkout/success?order_id=' . $orderId)->with('success', 'Order placed successfully');
    }

    public function success()
    {
        $orderId = $this->request->getVar('order_id');
        $order = $this->orderModel->getOrderWithItems($orderId);

        if (!$order || $order['user_id'] != session()->get('user_id')) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title' => 'Order Confirmation - Ecommerce Store',
            'order' => $order,
        ];

        return view('frontend/checkout_success', $data);
    }
}
