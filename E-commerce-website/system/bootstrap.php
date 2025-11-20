<?php

/**
 * CodeIgniter Bootstrap
 *
 * This file is responsible for bootstrapping the CodeIgniter framework.
 */

// Ensure we have the minimum PHP version
if (version_compare(PHP_VERSION, '8.0.0', '<')) {
    die('Your PHP version must be 8.0.0 or higher to run CodeIgniter 4. Current version: ' . PHP_VERSION);
}

// Define the framework version
define('CI_VERSION', '4.4.0');

// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', ENVIRONMENT === 'development' ? '1' : '0');

// Set default timezone
date_default_timezone_set('UTC');

require_once SYSTEMPATH . 'Autoloader/Autoloader.php';
require_once SYSTEMPATH . 'Config/AutoloadConfig.php';

require_once APPPATH . 'Config/Autoload.php';

$loader = new \CodeIgniter\Autoloader\Autoloader();
$autoloadConfig = new \Config\Autoload();
$loader->initialize($autoloadConfig);
$loader->register();

require_once APPPATH . 'Helpers/common_helper.php';
