<?php

namespace App\Models;

use CodeIgniter\Model;

class Review extends Model
{
    protected string $table = 'reviews';
    protected string $primaryKey = 'id';
    protected bool $useAutoIncrement = true;
    protected string $returnType = 'array';
    protected array $allowedFields = ['product_id', 'user_id', 'rating', 'comment', 'status'];
    protected bool $useTimestamps = true;
    protected string $createdField = 'created_at';
}
