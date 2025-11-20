<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\User;

class CustomerController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function index()
    {
        $customers = $this->userModel->where('role', 'user')->findAll();

        $data = [
            'title' => 'Manage Customers',
            'customers' => $customers,
        ];

        return view('admin/customers/index', $data);
    }

    public function show($id)
    {
        $customer = $this->userModel->find($id);

        if (!$customer || $customer['role'] !== 'user') {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title' => 'Customer Details',
            'customer' => $customer,
        ];

        return view('admin/customers/show', $data);
    }

    public function update($id)
    {
        $userData = [
            'status' => $this->request->getPost('status'),
        ];

        if ($this->userModel->update($id, $userData)) {
            return redirect()->back()->with('success', 'Customer updated successfully');
        }

        return redirect()->back()->with('error', 'Failed to update customer');
    }
}
