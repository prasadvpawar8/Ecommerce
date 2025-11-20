<?php

namespace CodeIgniter;

class Model
{
    protected string $table = '';
    protected string $primaryKey = 'id';
    protected bool $useAutoIncrement = true;
    protected string $returnType = 'array';
    protected array $allowedFields = [];
    protected bool $useTimestamps = false;
    protected string $createdField = 'created_at';
    protected string $updatedField = 'updated_at';
    
    protected $db;
    protected $builder;

    public function __construct()
    {
        $this->db = \CodeIgniter\Database::connect();
        $this->resetBuilder();
    }

    protected function resetBuilder()
    {
        $this->builder = $this->db->table($this->table);
    }

    public function find($id)
    {
        $this->resetBuilder();
        return $this->builder->where($this->primaryKey, $id)->first();
    }

    public function findAll(?int $limit = null, int $offset = 0)
    {
        if ($limit) {
            $this->builder->limit($limit, $offset);
        }
        $result = $this->builder->get()->getResultArray();
        $this->resetBuilder();
        return $result;
    }

    public function where(string $key, $value = null)
    {
        $this->builder->where($key, $value);
        return $this;
    }

    public function orWhere(string $key, $value = null)
    {
        $this->builder->orWhere($key, $value);
        return $this;
    }

    public function like(string $field, string $match = '', string $side = 'both')
    {
        $this->builder->like($field, $match, $side);
        return $this;
    }

    public function orLike(string $field, string $match = '', string $side = 'both')
    {
        $this->builder->orLike($field, $match, $side);
        return $this;
    }

    public function limit(?int $value = null, int $offset = 0)
    {
        if ($value) {
            $this->builder->limit($value, $offset);
        }
        return $this;
    }

    public function orderBy(string $orderby, string $direction = 'ASC')
    {
        $this->builder->orderBy($orderby, $direction);
        return $this;
    }

    public function join(string $table, string $cond, string $type = 'inner')
    {
        $this->builder->join($table, $cond, $type);
        return $this;
    }

    public function select(string $select = '*')
    {
        $this->builder->select($select);
        return $this;
    }

    public function first()
    {
        $result = $this->builder->first();
        $this->resetBuilder();
        return $result;
    }

    public function countAllResults(bool $reset = true)
    {
        $count = $this->builder->countAllResults($reset);
        $this->resetBuilder();
        return $count;
    }

    public function insert(array $data)
    {
        $this->resetBuilder();
        if ($this->useTimestamps && $this->createdField) {
            $data[$this->createdField] = date('Y-m-d H:i:s');
        }

        return $this->builder->insert($data);
    }

    public function update(int $id, array $data)
    {
        $this->resetBuilder();
        if ($this->useTimestamps && $this->updatedField) {
            $data[$this->updatedField] = date('Y-m-d H:i:s');
        }

        return $this->builder->where($this->primaryKey, $id)->update($data);
    }

    public function delete(int $id)
    {
        $this->resetBuilder();
        return $this->builder->where($this->primaryKey, $id)->delete();
    }
}
