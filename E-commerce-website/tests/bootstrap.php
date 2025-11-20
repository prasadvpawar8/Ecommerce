<?php

/**
 * Test Bootstrap
 *
 * This file is used to bootstrap the testing environment.
 */

// Ensure we have the minimum PHP version
if (version_compare(PHP_VERSION, '8.0.0', '<')) {
    die('Your PHP version must be 8.0.0 or higher to run CodeIgniter 4. Current version: ' . PHP_VERSION);
}

define('FCPATH', __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR);

// Load environment variables
if (file_exists(FCPATH . '.env')) {
    require_once FCPATH . '.env';
}

$pathsConfig = FCPATH . 'app/Config/Paths.php';

if (!file_exists($pathsConfig)) {
    throw new Exception("Paths config file not found: {$pathsConfig}");
}

require_once $pathsConfig;

$paths = new Config\Paths();

define('ROOTPATH', $paths->rootPath);
define('SYSTEMPATH', $paths->systemPath);
define('APPPATH', $paths->appPath);
define('WRITEPATH', $paths->writePath);
define('ENVIRONMENT', 'testing');

// Ensure the current directory is in the include path
set_include_path(get_include_path() . PATH_SEPARATOR . APPPATH);

// Bootstrap the framework
require_once SYSTEMPATH . 'bootstrap.php';
