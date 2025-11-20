<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;
use App\Models\Product as ProductModel;
use App\Models\Category;
use App\Models\Review;

class Product extends BaseController
{
    protected $productModel;
    protected $categoryModel;
    protected $reviewModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
        $this->categoryModel = new Category();
        $this->reviewModel = new Review();
    }

    public function index()
    {
        $page = $this->request->getVar('page') ?? 1;
        $limit = 12;
        $offset = ($page - 1) * $limit;
        $category = $this->request->getVar('category');

        if ($category) {
            $products = $this->productModel->getProductsByCategory($category, $limit, $offset);
            $total = $this->productModel->where('category_id', $category)->where('status', 'active')->countAllResults();
        } else {
            $products = $this->productModel->getActiveProducts($limit, $offset);
            $total = $this->productModel->where('status', 'active')->countAllResults();
        }

        $data = [
            'title' => 'Products - Ecommerce Store',
            'products' => $products,
            'categories' => $this->categoryModel->getActiveCategories(),
            'current_page' => $page,
            'total_pages' => ceil($total / $limit),
            'total_products' => $total,
        ];

        return view('frontend/product_list', $data);
    }

    public function detail($id)
    {
        $product = $this->productModel->getProductWithCategory($id);

        if (!$product) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title' => $product['name'] . ' - Ecommerce Store',
            'product' => $product,
            'related_products' => $this->productModel->getProductsByCategory($product['category_id'], 4),
            'reviews' => $this->reviewModel->where('product_id', $id)->where('status', 'approved')->findAll(),
        ];

        return view('frontend/product_detail', $data);
    }

    public function search()
    {
        $keyword = $this->request->getVar('q');
        $page = $this->request->getVar('page') ?? 1;
        $limit = 12;
        $offset = ($page - 1) * $limit;

        if (!$keyword) {
            return redirect()->to('/products');
        }

        $products = $this->productModel->searchProducts($keyword, $limit, $offset);
        $total = $this->productModel->like('name', $keyword)
                                    ->orLike('description', $keyword)
                                    ->where('status', 'active')
                                    ->countAllResults();

        $data = [
            'title' => 'Search Results - ' . $keyword,
            'products' => $products,
            'keyword' => $keyword,
            'current_page' => $page,
            'total_pages' => ceil($total / $limit),
        ];

        return view('frontend/search_results', $data);
    }
}
