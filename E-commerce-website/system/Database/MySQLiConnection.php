<?php

namespace CodeIgniter\Database;

/**
 * MySQLi Database Connection
 */
class MySQLiConnection implements ConnectionInterface
{
    protected $connection;
    protected $config = [];

    public function __construct($config)
    {
        $this->config = $config;
        $this->connect();
    }

    public function connect()
    {
        $this->connection = @mysqli_connect(
            $this->config['hostname'] ?? 'localhost',
            $this->config['username'] ?? 'root',
            $this->config['password'] ?? '',
            $this->config['database'] ?? ''
        );

        if (!$this->connection) {
            throw new \Exception('Database connection failed: ' . mysqli_connect_error());
        }

        // Set charset
        if (isset($this->config['charset'])) {
            mysqli_set_charset($this->connection, $this->config['charset']);
        }

        return $this->connection;
    }

    public function query($sql)
    {
        return mysqli_query($this->connection, $sql);
    }

    public function execute($sql, $bindings = [])
    {
        // Prepare and execute with bindings
        $stmt = mysqli_prepare($this->connection, $sql);
        if ($bindings) {
            mysqli_stmt_bind_param($stmt, str_repeat('s', count($bindings)), ...$bindings);
        }
        return mysqli_stmt_execute($stmt);
    }

    public function close()
    {
        if ($this->connection) {
            mysqli_close($this->connection);
        }
    }

    public function escape($str)
    {
        return mysqli_real_escape_string($this->connection, $str);
    }

    public function table($table)
    {
        $builder = new \CodeIgniter\Database\BaseBuilder($this);
        $builder->table($table);
        return $builder;
    }
}
