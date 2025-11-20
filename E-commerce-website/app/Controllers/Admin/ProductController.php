<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Product;
use App\Models\Category;

class ProductController extends BaseController
{
    protected $productModel;
    protected $categoryModel;

    public function __construct()
    {
        $this->productModel = new Product();
        $this->categoryModel = new Category();
    }

    public function index()
    {
        $products = $this->productModel->select('products.*, categories.name as category_name')
                                       ->join('categories', 'categories.id = products.category_id')
                                       ->findAll();

        $data = [
            'title' => 'Manage Products',
            'products' => $products,
        ];

        return view('admin/products/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Add Product',
            'categories' => $this->categoryModel->getActiveCategories(),
        ];

        return view('admin/products/create', $data);
    }

    public function store()
    {
        $productData = [
            'category_id' => $this->request->getPost('category_id'),
            'name' => $this->request->getPost('name'),
            'slug' => url_title($this->request->getPost('name'), '-', true),
            'description' => $this->request->getPost('description'),
            'price' => $this->request->getPost('price'),
            'discount_price' => $this->request->getPost('discount_price'),
            'stock' => $this->request->getPost('stock'),
            'sku' => $this->request->getPost('sku'),
            'status' => $this->request->getPost('status'),
        ];

        if ($this->productModel->insert($productData)) {
            return redirect()->to('/admin/products')->with('success', 'Product added successfully');
        }

        return redirect()->back()->with('error', 'Failed to add product');
    }

    public function edit($id)
    {
        $product = $this->productModel->find($id);

        if (!$product) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title' => 'Edit Product',
            'product' => $product,
            'categories' => $this->categoryModel->getActiveCategories(),
        ];

        return view('admin/products/edit', $data);
    }

    public function update($id)
    {
        $productData = [
            'category_id' => $this->request->getPost('category_id'),
            'name' => $this->request->getPost('name'),
            'slug' => url_title($this->request->getPost('name'), '-', true),
            'description' => $this->request->getPost('description'),
            'price' => $this->request->getPost('price'),
            'discount_price' => $this->request->getPost('discount_price'),
            'stock' => $this->request->getPost('stock'),
            'sku' => $this->request->getPost('sku'),
            'status' => $this->request->getPost('status'),
        ];

        if ($this->productModel->update($id, $productData)) {
            return redirect()->to('/admin/products')->with('success', 'Product updated successfully');
        }

        return redirect()->back()->with('error', 'Failed to update product');
    }

    public function delete($id)
    {
        if ($this->productModel->delete($id)) {
            return redirect()->to('/admin/products')->with('success', 'Product deleted successfully');
        }

        return redirect()->back()->with('error', 'Failed to delete product');
    }
}
