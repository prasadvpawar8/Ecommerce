<?php

namespace CodeIgniter\Config;

/**
 * Autoload Configuration
 *
 * This configuration class handles autoloading of classes, helpers, and files.
 */
class AutoloadConfig
{
    /**
     * PSR-4 compatible namespace prefix to path mapping.
     */
    public array $psr4 = [];

    /**
     * Class map array for faster loading.
     */
    public array $classmap = [];

    /**
     * Files to autoload.
     */
    public array $files = [];

    /**
     * Helpers to load.
     */
    public array $helpers = [];
}
