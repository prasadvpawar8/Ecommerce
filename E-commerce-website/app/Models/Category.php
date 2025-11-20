<?php

namespace App\Models;

use CodeIgniter\Model;

class Category extends Model
{
    protected string $table = 'categories';
    protected string $primaryKey = 'id';
    protected bool $useAutoIncrement = true;
    protected string $returnType = 'array';
    protected array $allowedFields = ['name', 'slug', 'description', 'image', 'status'];
    protected bool $useTimestamps = true;
    protected string $createdField = 'created_at';
    protected string $updatedField = 'updated_at';

    public function getActiveCategories()
    {
        return $this->where('status', 'active')->findAll();
    }

    public function getCategoryBySlug($slug)
    {
        return $this->where('slug', $slug)->first();
    }
}
