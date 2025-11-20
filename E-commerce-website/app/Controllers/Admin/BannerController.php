<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Banner;

class BannerController extends BaseController
{
    protected $bannerModel;

    public function __construct()
    {
        $this->bannerModel = new Banner();
    }

    public function index()
    {
        $data = [
            'title' => 'Manage Banners',
            'banners' => $this->bannerModel->orderBy('sort_order', 'ASC')->findAll(),
        ];

        return view('admin/banners/index', $data);
    }

    public function create()
    {
        return view('admin/banners/create', ['title' => 'Add Banner']);
    }

    public function store()
    {
        $bannerData = [
            'title' => $this->request->getPost('title'),
            'link' => $this->request->getPost('link'),
            'status' => $this->request->getPost('status'),
            'sort_order' => $this->request->getPost('sort_order'),
        ];

        if ($this->productModel->insert($bannerData)) {
            return redirect()->to('/admin/banners')->with('success', 'Banner added successfully');
        }

        return redirect()->back()->with('error', 'Failed to add banner');
    }

    public function edit($id)
    {
        $banner = $this->bannerModel->find($id);

        if (!$banner) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title' => 'Edit Banner',
            'banner' => $banner,
        ];

        return view('admin/banners/edit', $data);
    }

    public function update($id)
    {
        $bannerData = [
            'title' => $this->request->getPost('title'),
            'link' => $this->request->getPost('link'),
            'status' => $this->request->getPost('status'),
            'sort_order' => $this->request->getPost('sort_order'),
        ];

        if ($this->bannerModel->update($id, $bannerData)) {
            return redirect()->to('/admin/banners')->with('success', 'Banner updated successfully');
        }

        return redirect()->back()->with('error', 'Failed to update banner');
    }

    public function delete($id)
    {
        if ($this->bannerModel->delete($id)) {
            return redirect()->to('/admin/banners')->with('success', 'Banner deleted successfully');
        }

        return redirect()->back()->with('error', 'Failed to delete banner');
    }
}
