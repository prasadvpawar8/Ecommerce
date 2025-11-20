<?php

/**
 * CodeIgniter
 *
 * An open source application development framework for PHP
 *
 * This content is released under the MIT License (MIT)
 *
 * Copyright (c) 2014-2019 British Columbia Institute of Technology
 *
 * Permission is hereby granted, free of charge, to any person obtaining a copy
 * of this software and associated documentation files (the "Software"), to deal
 * in the Software without restriction, including without limitation the rights
 * to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
 * copies of the Software, and to permit persons to whom the Software is
 * furnished to do so, subject to the following conditions:
 *
 * The above copyright notice and this permission notice shall be included in
 * all copies or substantial portions of the Software.
 */

define('FCPATH', __DIR__ . DIRECTORY_SEPARATOR);

require_once FCPATH . '../system/Config/BaseConfig.php';

// Load environment variables
if (file_exists(FCPATH . '../.env')) {
    require_once FCPATH . '../.env';
}

$pathsConfig = FCPATH . '../app/Config/Paths.php';

if (!file_exists($pathsConfig)) {
    throw new Exception("Paths config file not found: {$pathsConfig}");
}

require_once $pathsConfig;

$paths = new Config\Paths();

define('ROOTPATH', $paths->rootPath);
define('SYSTEMPATH', $paths->systemPath);
define('APPPATH', $paths->appPath);
define('WRITEPATH', $paths->writePath);
define('ENVIRONMENT', getenv('CI_ENVIRONMENT') ?: 'development');

define('APP_NAMESPACE', 'App');

// Ensure the current directory is in the include path
set_include_path(get_include_path() . PATH_SEPARATOR . APPPATH);

require_once SYSTEMPATH . 'bootstrap.php';

// Now run the application
$app = new \CodeIgniter\CodeIgniter(new \Config\App());
$app->run();
