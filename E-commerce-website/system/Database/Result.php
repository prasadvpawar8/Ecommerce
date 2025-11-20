<?php

namespace CodeIgniter\Database;

/**
 * Database Result Set
 */
class Result
{
    protected $result;

    public function __construct($result)
    {
        $this->result = $result;
    }

    public function getResultArray()
    {
        $data = [];
        if ($this->result && is_object($this->result)) {
            while ($row = mysqli_fetch_assoc($this->result)) {
                $data[] = $row;
            }
        }
        return $data;
    }

    public function getRowArray()
    {
        if ($this->result && is_object($this->result)) {
            return mysqli_fetch_assoc($this->result);
        }
        return null;
    }

    public function getNumRows()
    {
        if ($this->result && is_object($this->result)) {
            return mysqli_num_rows($this->result);
        }
        return 0;
    }
}
