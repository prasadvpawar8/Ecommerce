<?php

namespace App\Models;

use CodeIgniter\Model;

class Wishlist extends Model
{
    protected string $table = 'wishlist';
    protected string $primaryKey = 'id';
    protected bool $useAutoIncrement = true;
    protected string $returnType = 'array';
    protected array $allowedFields = ['user_id', 'product_id'];
    protected bool $useTimestamps = true;
    protected string $createdField = 'created_at';
}
