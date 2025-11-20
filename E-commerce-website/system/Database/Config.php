<?php

namespace CodeIgniter\Database;

use CodeIgniter\Config\BaseConfig;

/**
 * Database Configuration
 */
class Config extends BaseConfig
{
    /**
     * Stores the configurations for all database groups
     *
     * @var array
     */
    public $default = [];

    /**
     * Stores the test database configuration
     *
     * @var array
     */
    public $tests = [];

    /**
     * This allows the database class to determine which database group to use
     * if no group was specified when running a query
     *
     * @var string
     */
    public $defaultGroup = 'default';

    /**
     * The failover flag
     *
     * @var boolean
     */
    public $failover = [];

    /**
     * Your identifier quoting character. This is used to escape
     * reserved characters and user-defined identifiers.
     *
     * @var string
     */
    public $quotingCharacter = '`';

    public function __construct()
    {
        $this->defaultGroup = 'default';
    }
}
