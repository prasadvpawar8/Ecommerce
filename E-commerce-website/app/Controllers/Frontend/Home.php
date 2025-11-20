<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;
use App\Models\Product;
use App\Models\Category;
use App\Models\Banner;

class Home extends BaseController
{
    protected $productModel;
    protected $categoryModel;
    protected $bannerModel;

    public function __construct()
    {
        $this->productModel = new Product();
        $this->categoryModel = new Category();
        $this->bannerModel = new Banner();
    }

    public function index()
    {
        $data = [
            'title' => 'Home - Ecommerce Store',
            'banners' => $this->bannerModel->where('status', 'active')->orderBy('sort_order', 'ASC')->findAll(),
            'featured_products' => $this->productModel->getActiveProducts(8),
            'categories' => $this->categoryModel->getActiveCategories(),
        ];

        return view('frontend/home', $data);
    }
}
