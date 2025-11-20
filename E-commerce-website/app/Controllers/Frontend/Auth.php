<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;
use App\Models\User;

class Auth extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function login()
    {
        if (session()->get('user_id')) {
            return redirect()->to('/');
        }

        return view('frontend/login', ['title' => 'Login - Ecommerce Store']);
    }

    public function loginProcess()
    {
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $this->userModel->verifyPassword($email, $password);

        if ($user) {
            session()->set([
                'user_id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $user['role'],
            ]);

            if ($user['role'] === 'admin') {
                return redirect()->to('/admin');
            }

            return redirect()->to('/')->with('success', 'Login successful');
        }

        return redirect()->back()->with('error', 'Invalid email or password');
    }

    public function register()
    {
        if (session()->get('user_id')) {
            return redirect()->to('/');
        }

        return view('frontend/register', ['title' => 'Register - Ecommerce Store']);
    }

    public function registerProcess()
    {
        $data = [
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),
            'phone' => $this->request->getPost('phone'),
            'role' => 'user',
            'status' => 'active',
        ];

        if ($this->userModel->createUser($data)) {
            $user = $this->userModel->getUserByEmail($data['email']);
            session()->set([
                'user_id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $user['role'],
            ]);

            return redirect()->to('/')->with('success', 'Registration successful');
        }

        return redirect()->back()->with('error', 'Registration failed');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/')->with('success', 'Logged out successfully');
    }
}
