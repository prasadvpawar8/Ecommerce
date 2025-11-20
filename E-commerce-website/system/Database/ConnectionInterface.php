<?php

namespace CodeIgniter\Database;

/**
 * Database Connection Interface
 */
interface ConnectionInterface
{
    public function query($sql);
    public function execute($sql, $bindings = []);
    public function close();
}
