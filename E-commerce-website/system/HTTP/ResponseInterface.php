<?php

namespace CodeIgniter\HTTP;

interface ResponseInterface
{
    public function redirect(string $uri = '', string $method = 'auto', ?int $code = null);
    public function setStatusCode(int $code, string $reason = '');
}
