<?php

namespace App\Models;

use CodeIgniter\Model;

class Banner extends Model
{
    protected string $table = 'banners';
    protected string $primaryKey = 'id';
    protected bool $useAutoIncrement = true;
    protected string $returnType = 'array';
    protected array $allowedFields = ['title', 'image', 'link', 'status', 'sort_order'];
    protected bool $useTimestamps = true;
    protected string $createdField = 'created_at';
    protected string $updatedField = 'updated_at';
}
