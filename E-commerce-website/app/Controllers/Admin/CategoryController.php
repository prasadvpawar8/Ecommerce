<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Category;

class CategoryController extends BaseController
{
    protected $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new Category();
    }

    public function index()
    {
        $data = [
            'title' => 'Manage Categories',
            'categories' => $this->categoryModel->findAll(),
        ];

        return view('admin/categories/index', $data);
    }

    public function create()
    {
        return view('admin/categories/create', ['title' => 'Add Category']);
    }

    public function store()
    {
        $categoryData = [
            'name' => $this->request->getPost('name'),
            'slug' => url_title($this->request->getPost('name'), '-', true),
            'description' => $this->request->getPost('description'),
            'status' => $this->request->getPost('status'),
        ];

        if ($this->categoryModel->insert($categoryData)) {
            return redirect()->to('/admin/categories')->with('success', 'Category added successfully');
        }

        return redirect()->back()->with('error', 'Failed to add category');
    }

    public function edit($id)
    {
        $category = $this->categoryModel->find($id);

        if (!$category) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title' => 'Edit Category',
            'category' => $category,
        ];

        return view('admin/categories/edit', $data);
    }

    public function update($id)
    {
        $categoryData = [
            'name' => $this->request->getPost('name'),
            'slug' => url_title($this->request->getPost('name'), '-', true),
            'description' => $this->request->getPost('description'),
            'status' => $this->request->getPost('status'),
        ];

        if ($this->categoryModel->update($id, $categoryData)) {
            return redirect()->to('/admin/categories')->with('success', 'Category updated successfully');
        }

        return redirect()->back()->with('error', 'Failed to update category');
    }

    public function delete($id)
    {
        if ($this->categoryModel->delete($id)) {
            return redirect()->to('/admin/categories')->with('success', 'Category deleted successfully');
        }

        return redirect()->back()->with('error', 'Failed to delete category');
    }
}
