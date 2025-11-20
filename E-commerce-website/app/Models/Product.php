<?php

namespace App\Models;

use CodeIgniter\Model;

class Product extends Model
{
    protected string $table = 'products';
    protected string $primaryKey = 'id';
    protected bool $useAutoIncrement = true;
    protected string $returnType = 'array';
    protected array $allowedFields = ['category_id', 'name', 'slug', 'description', 'price', 'discount_price', 'stock', 'image', 'gallery', 'sku', 'status'];
    protected bool $useTimestamps = true;
    protected string $createdField = 'created_at';
    protected string $updatedField = 'updated_at';

    public function getActiveProducts($limit = 12, $offset = 0)
    {
        $this->resetBuilder();
        return $this->where('status', 'active')
                    ->limit($limit, $offset)
                    ->findAll();
    }

    public function getProductsByCategory($categoryId, $limit = 12, $offset = 0)
    {
        $this->resetBuilder();
        return $this->where('category_id', $categoryId)
                    ->where('status', 'active')
                    ->limit($limit, $offset)
                    ->findAll();
    }

    public function searchProducts($keyword, $limit = 12, $offset = 0)
    {
        $this->resetBuilder();
        return $this->like('name', $keyword)
                    ->orLike('description', $keyword)
                    ->where('status', 'active')
                    ->limit($limit, $offset)
                    ->findAll();
    }

    public function getProductWithCategory($id)
    {
        $this->resetBuilder();
        return $this->select('products.*, categories.name as category_name')
                    ->join('categories', 'categories.id = products.category_id')
                    ->where('products.id', $id)
                    ->first();
    }
}
