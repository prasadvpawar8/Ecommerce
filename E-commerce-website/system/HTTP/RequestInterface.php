<?php

namespace CodeIgniter\HTTP;

interface RequestInterface
{
    public function getVar(?string $index = null, $filter = null);
    public function getPost(?string $index = null, $filter = null);
    public function getGet(?string $index = null, $filter = null);
}
