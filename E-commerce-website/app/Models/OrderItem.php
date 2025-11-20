<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderItem extends Model
{
    protected string $table = 'order_items';
    protected string $primaryKey = 'id';
    protected bool $useAutoIncrement = true;
    protected string $returnType = 'array';
    protected array $allowedFields = ['order_id', 'product_id', 'product_name', 'product_price', 'quantity', 'subtotal'];
    protected bool $useTimestamps = true;
    protected string $createdField = 'created_at';
}
