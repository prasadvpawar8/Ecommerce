<?php
// ...existing code...

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, ?array $arguments = null)
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/auth/login')->with('error', 'Please login first');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, ?array $arguments = null)
    {
    }
}