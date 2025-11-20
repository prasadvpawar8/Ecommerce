<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Category;

class Dashboard extends BaseController
{
    protected $orderModel;
    protected $productModel;
    protected $userModel;
    protected $categoryModel;

    public function __construct()
    {
        $this->orderModel = new Order();
        $this->productModel = new Product();
        $this->userModel = new User();
        $this->categoryModel = new Category();
    }

    public function index()
    {
        $data = [
            'title' => 'Admin Dashboard',
            'total_orders' => $this->orderModel->countAllResults(),
            'total_products' => $this->productModel->countAllResults(),
            'total_users' => $this->userModel->where('role', 'user')->countAllResults(),
            'total_categories' => $this->categoryModel->countAllResults(),
            'recent_orders' => $this->orderModel->orderBy('created_at', 'DESC')->limit(10)->findAll(),
            'total_revenue' => $this->orderModel->selectSum('total_amount')->where('payment_status', 'completed')->first()['total_amount'] ?? 0,
        ];

        return view('admin/dashboard', $data);
    }
}
