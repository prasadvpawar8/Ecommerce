<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;
use App\Models\Wishlist as WishlistModel;
use App\Models\Product;

class Wishlist extends BaseController
{
    protected $wishlistModel;
    protected $productModel;

    public function __construct()
    {
        $this->wishlistModel = new WishlistModel();
        $this->productModel = new Product();
    }

    public function index()
    {
        $userId = session()->get('user_id');
        $wishlistItems = $this->wishlistModel->select('wishlist.*, products.name, products.price, products.discount_price, products.image')
                                             ->join('products', 'products.id = wishlist.product_id')
                                             ->where('wishlist.user_id', $userId)
                                             ->findAll();

        $data = [
            'title' => 'Wishlist - Ecommerce Store',
            'wishlist_items' => $wishlistItems,
        ];

        return view('frontend/wishlist', $data);
    }

    public function add()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'Invalid request']);
        }

        $userId = session()->get('user_id');
        $productId = $this->request->getPost('product_id');

        $product = $this->productModel->find($productId);
        if (!$product) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Product not found']);
        }

        $existing = $this->wishlistModel->where('user_id', $userId)
                                        ->where('product_id', $productId)
                                        ->first();

        if ($existing) {
            return $this->response->setJSON(['error' => 'Product already in wishlist']);
        }

        $this->wishlistModel->insert(['user_id' => $userId, 'product_id' => $productId]);

        return $this->response->setJSON(['success' => true, 'message' => 'Added to wishlist']);
    }

    public function remove()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'Invalid request']);
        }

        $userId = session()->get('user_id');
        $productId = $this->request->getPost('product_id');

        $this->wishlistModel->where('user_id', $userId)
                           ->where('product_id', $productId)
                           ->delete();

        return $this->response->setJSON(['success' => true, 'message' => 'Removed from wishlist']);
    }
}
