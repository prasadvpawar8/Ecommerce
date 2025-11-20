<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;
use App\Models\Cart as CartModel;
use App\Models\Product;

class Cart extends BaseController
{
    protected $cartModel;
    protected $productModel;

    public function __construct()
    {
        $this->cartModel = new CartModel();
        $this->productModel = new Product();
    }

    public function index()
    {
        $userId = session()->get('user_id');
        $cartItems = $this->cartModel->getUserCart($userId);
        $total = $this->cartModel->getCartTotal($userId);

        $data = [
            'title' => 'Shopping Cart - Ecommerce Store',
            'cart_items' => $cartItems,
            'total' => $total,
        ];

        return view('frontend/cart', $data);
    }

    public function add()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'Invalid request']);
        }

        $userId = session()->get('user_id');
        $productId = $this->request->getPost('product_id');
        $quantity = $this->request->getPost('quantity') ?? 1;

        $product = $this->productModel->find($productId);
        if (!$product) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Product not found']);
        }

        $this->cartModel->addToCart($userId, $productId, $quantity);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Product added to cart',
            'cart_count' => $this->cartModel->where('user_id', $userId)->countAllResults(),
        ]);
    }

    public function update()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'Invalid request']);
        }

        $userId = session()->get('user_id');
        $productId = $this->request->getPost('product_id');
        $quantity = $this->request->getPost('quantity');

        if ($quantity <= 0) {
            $this->cartModel->removeFromCart($userId, $productId);
        } else {
            $this->cartModel->where('user_id', $userId)
                           ->where('product_id', $productId)
                           ->update(null, ['quantity' => $quantity]);
        }

        $total = $this->cartModel->getCartTotal($userId);

        return $this->response->setJSON([
            'success' => true,
            'total' => $total,
        ]);
    }

    public function remove()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'Invalid request']);
        }

        $userId = session()->get('user_id');
        $productId = $this->request->getPost('product_id');

        $this->cartModel->removeFromCart($userId, $productId);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Product removed from cart',
        ]);
    }
}
