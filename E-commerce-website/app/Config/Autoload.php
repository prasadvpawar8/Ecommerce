<?php

namespace Config;

use CodeIgniter\Config\AutoloadConfig;

class Autoload extends AutoloadConfig
{
    /**
     * ----
     * Namespaces
     * ----
     *
     * This tells the autoloader the default location to look for a class
     * if it cannot be found in the standard locations.
     */
    public array $psr4 = [
        'App'       => APPPATH . '/',
        'Config'    => APPPATH . 'Config' . DIRECTORY_SEPARATOR,
        'CodeIgniter' => SYSTEMPATH . '/',
    ];

    /**
     * ----
     * Class Map
     * ----
     *
     * The class map provides a mapping of class => path of the class file.
     * array('My_class' => '/path/to/class/file.php', ...)
     */
    public array $classmap = [];

    /**
     * ----
     * Files
     * ----
     *
     * The files array provides a list of paths to __autoload files that
     * should be automatically included.
     */
    public array $files = [];

    /**
     * ----
     * Helpers
     * ----
     *
     * The helpers array provides a list of helper files that should be
     * automatically included.
     */
    public array $helpers = [
        'common',
    ];
}
