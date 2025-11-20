<?php

namespace CodeIgniter;

use CodeIgniter\Database\MySQLiConnection;

/**
 * Database Manager
 * Handles database connections and instance management
 */
class Database
{
    protected static $instances = [];
    protected static $config;

    public static function connect($group = 'default')
    {
        if (!isset(self::$instances[$group])) {
            self::$config = config('Database');
            
            if (!isset(self::$config->$group)) {
                throw new \Exception("Database group '{$group}' not found in configuration");
            }

            $dbConfig = (array)self::$config->$group;
            
            switch ($dbConfig['DBDriver'] ?? 'MySQLi') {
                case 'MySQLi':
                    self::$instances[$group] = new MySQLiConnection($dbConfig);
                    break;
                default:
                    throw new \Exception("Unsupported database driver: " . $dbConfig['DBDriver']);
            }
        }

        return self::$instances[$group];
    }
}
