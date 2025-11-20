<?php

namespace CodeIgniter\Database;

/**
 * Database Query Builder
 */
class BaseBuilder
{
    protected $connection;
    protected $table = '';
    protected $select = ['*'];
    protected $where = [];
    protected $join = [];
    protected $limit = null;
    protected $offset = 0;
    protected $orderBy = [];
    protected $groupBy = [];
    protected $having = [];

    public function __construct($connection)
    {
        $this->connection = $connection;
    }

    public function table($table)
    {
        $this->table = $table;
        return $this;
    }

    public function select($select = '*')
    {
        if (is_string($select)) {
            $this->select = [$select];
        } elseif (is_array($select)) {
            $this->select = $select;
        }
        return $this;
    }

    public function where($key, $value = null)
    {
        if (is_array($key)) {
            foreach ($key as $k => $v) {
                $this->where[] = ['key' => $k, 'value' => $v, 'operator' => '='];
            }
        } else {
            $this->where[] = ['key' => $key, 'value' => $value, 'operator' => '='];
        }
        return $this;
    }

    public function orWhere($key, $value = null)
    {
        $this->where[] = ['key' => $key, 'value' => $value, 'operator' => '=', 'or' => true];
        return $this;
    }

    public function like($field, $match = '', $side = 'both')
    {
        $likeValue = '';
        if ($side === 'before' || $side === 'both') $likeValue = '%';
        $likeValue .= $match;
        if ($side === 'after' || $side === 'both') $likeValue .= '%';

        $this->where[] = ['key' => $field, 'value' => $likeValue, 'operator' => 'LIKE'];
        return $this;
    }

    public function orLike($field, $match = '', $side = 'both')
    {
        $likeValue = '';
        if ($side === 'before' || $side === 'both') $likeValue = '%';
        $likeValue .= $match;
        if ($side === 'after' || $side === 'both') $likeValue .= '%';

        $this->where[] = ['key' => $field, 'value' => $likeValue, 'operator' => 'LIKE', 'or' => true];
        return $this;
    }

    public function join($table, $cond, $type = 'inner')
    {
        $this->join[] = ['table' => $table, 'condition' => $cond, 'type' => strtoupper($type)];
        return $this;
    }

    public function limit($limit, $offset = 0)
    {
        $this->limit = $limit;
        $this->offset = $offset;
        return $this;
    }

    public function orderBy($orderBy, $direction = 'ASC')
    {
        $this->orderBy[$orderBy] = strtoupper($direction);
        return $this;
    }

    public function groupBy($groupBy)
    {
        if (is_string($groupBy)) {
            $this->groupBy[] = $groupBy;
        } elseif (is_array($groupBy)) {
            $this->groupBy = array_merge($this->groupBy, $groupBy);
        }
        return $this;
    }

    public function having($key, $value = null)
    {
        $this->having[] = ['key' => $key, 'value' => $value];
        return $this;
    }

    public function get()
    {
        $sql = $this->buildSelect();
        $result = $this->connection->query($sql);
        return new Result($result);
    }

    public function first()
    {
        $this->limit(1);
        return $this->get()->getRowArray();
    }

    public function countAllResults($reset = true)
    {
        $sql = $this->buildCount();
        $result = $this->connection->query($sql);
        if ($row = mysqli_fetch_assoc($result)) {
            return (int)$row['count'];
        }
        return 0;
    }

    public function insert($data)
    {
        $columns = implode(',', array_keys($data));
        $values = implode("','", array_map([$this->connection, 'escape'], array_values($data)));
        $sql = "INSERT INTO `{$this->table}` ({$columns}) VALUES ('{$values}')";
        return $this->connection->query($sql);
    }

    public function update($data)
    {
        $set = [];
        foreach ($data as $key => $value) {
            $set[] = "`{$key}`='" . $this->connection->escape($value) . "'";
        }
        $sql = "UPDATE `{$this->table}` SET " . implode(',', $set);
        if (!empty($this->where)) {
            $sql .= " WHERE " . $this->buildWhere();
        }
        return $this->connection->query($sql);
    }

    public function delete()
    {
        $sql = "DELETE FROM `{$this->table}`";
        if (!empty($this->where)) {
            $sql .= " WHERE " . $this->buildWhere();
        }
        return $this->connection->query($sql);
    }

    protected function buildSelect()
    {
        $sql = "SELECT " . implode(',', $this->select) . " FROM `{$this->table}`";

        if (!empty($this->join)) {
            foreach ($this->join as $join) {
                $sql .= " {$join['type']} JOIN `{$join['table']}` ON {$join['condition']}";
            }
        }

        if (!empty($this->where)) {
            $sql .= " WHERE " . $this->buildWhere();
        }

        if (!empty($this->groupBy)) {
            $sql .= " GROUP BY " . implode(',', $this->groupBy);
        }

        if (!empty($this->having)) {
            $sql .= " HAVING ";
            $havingParts = [];
            foreach ($this->having as $h) {
                $havingParts[] = "`{$h['key']}`='" . $this->connection->escape($h['value']) . "'";
            }
            $sql .= implode(' AND ', $havingParts);
        }

        if (!empty($this->orderBy)) {
            $orderParts = [];
            foreach ($this->orderBy as $col => $dir) {
                $orderParts[] = "`{$col}` {$dir}";
            }
            $sql .= " ORDER BY " . implode(',', $orderParts);
        }

        if ($this->limit !== null) {
            $sql .= " LIMIT {$this->limit}";
            if ($this->offset > 0) {
                $sql .= " OFFSET {$this->offset}";
            }
        }

        return $sql;
    }

    protected function buildWhere()
    {
        $whereParts = [];
        $operator = 'AND';

        foreach ($this->where as $condition) {
            if (isset($condition['or']) && $condition['or']) {
                $operator = 'OR';
            }
            $op = $condition['operator'] ?? '=';
            $value = "'" . $this->connection->escape($condition['value']) . "'";
            $whereParts[] = "`{$condition['key']}` {$op} {$value}";
        }

        return implode(' ' . $operator . ' ', $whereParts);
    }

    protected function buildCount()
    {
        $sql = "SELECT COUNT(*) as count FROM `{$this->table}`";
        
        if (!empty($this->where)) {
            $sql .= " WHERE " . $this->buildWhere();
        }

        return $sql;
    }
}
