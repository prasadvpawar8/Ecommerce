<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Paths extends BaseConfig
{
    /**
     * ----
     * Paths
     * ----
     *
     * The path constants provide convenient access to the directories
     * used by the application. They are defined here as absolute paths
     * to avoid issues that can arise when using relative paths in various
     * parts of the application.
     */

    /**
     * The base path that is used for all paths unless a constant
     * is defined for that path group. Does NOT include a trailing slash.
     */
    public string $rootPath = __DIR__ . '/../../';

    /**
     * The base path for the application folder. By default the folder is
     * located at the same level as the system folder.
     */
    public string $appPath = __DIR__ . '/../../app/';

    /**
     * The path to the system folder. By default the folder is located 3 levels
     * up from this file.
     * Ensure the system folder path is correct
     */
    public string $systemPath = __DIR__ . '/../../system/';

    /**
     * The path to the writable directory.
     * This directory must be writable by the web server.
     */
    public string $writePath = __DIR__ . '/../../writable/';

    /**
     * The path to the tests directory.
     */
    public string $testsPath = __DIR__ . '/../../tests/';

    /**
     * The path to the public folder.
     */
    public string $publicPath = __DIR__ . '/../../public/';
}
