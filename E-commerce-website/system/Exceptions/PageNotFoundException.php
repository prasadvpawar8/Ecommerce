<?php

namespace CodeIgniter\Exceptions;

class PageNotFoundException extends \RuntimeException
{
    public static function forPageNotFound(): self
    {
        return new self('Page not found', 404);
    }
}
