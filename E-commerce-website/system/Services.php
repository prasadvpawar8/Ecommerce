<?php

namespace CodeIgniter;

/**
 * Services
 *
 * Static proxy to access common services
 */
class Services
{
    protected static $instances = [];

    public static function response()
    {
        if (!isset(self::$instances['response'])) {
            self::$instances['response'] = new \stdClass();
        }
        return self::$instances['response'];
    }

    public static function request()
    {
        if (!isset(self::$instances['request'])) {
            self::$instances['request'] = new \stdClass();
        }
        return self::$instances['request'];
    }

    public static function uri()
    {
        if (!isset(self::$instances['uri'])) {
            self::$instances['uri'] = new \stdClass();
        }
        return self::$instances['uri'];
    }

    public static function session()
    {
        if (!isset(self::$instances['session'])) {
            self::$instances['session'] = new \stdClass();
        }
        return self::$instances['session'];
    }

    public static function security()
    {
        if (!isset(self::$instances['security'])) {
            self::$instances['security'] = new \stdClass();
        }
        return self::$instances['security'];
    }

    public static function renderer()
    {
        if (!isset(self::$instances['renderer'])) {
            self::$instances['renderer'] = new \stdClass();
        }
        return self::$instances['renderer'];
    }
}
