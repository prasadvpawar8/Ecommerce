<?php

namespace App\Models;

use CodeIgniter\Model;

class Cart extends Model
{
    protected string $table = 'cart';
    protected string $primaryKey = 'id';
    protected bool $useAutoIncrement = true;
    protected string $returnType = 'array';
    protected array $allowedFields = ['user_id', 'product_id', 'quantity'];
    protected bool $useTimestamps = true;
    protected string $createdField = 'created_at';
    protected string $updatedField = 'updated_at';

    public function getUserCart($userId)
    {
        return $this->select('cart.*, products.name, products.price, products.discount_price, products.image')
                    ->join('products', 'products.id = cart.product_id')
                    ->where('cart.user_id', $userId)
                    ->findAll();
    }

    public function getCartTotal($userId)
    {
        $result = $this->selectSum('(COALESCE(products.discount_price, products.price) * cart.quantity)', 'total')
                       ->join('products', 'products.id = cart.product_id')
                       ->where('cart.user_id', $userId)
                       ->first();
        return $result['total'] ?? 0;
    }

    public function addToCart($userId, $productId, $quantity = 1)
    {
        $existing = $this->where('user_id', $userId)
                         ->where('product_id', $productId)
                         ->first();

        if ($existing) {
            return $this->update($existing['id'], ['quantity' => $existing['quantity'] + $quantity]);
        }

        return $this->insert(['user_id' => $userId, 'product_id' => $productId, 'quantity' => $quantity]);
    }

    public function removeFromCart($userId, $productId)
    {
        return $this->where('user_id', $userId)
                    ->where('product_id', $productId)
                    ->delete();
    }

    public function clearCart($userId)
    {
        return $this->where('user_id', $userId)->delete();
    }
}
