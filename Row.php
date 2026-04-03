<?php
require_once 'Database.php';

class Row {
    public $tableName = null;
    public $primaryKey = null;
    protected $db = null;
    public $data = [];

    public function __construct() {
        $this->db = new Database();
        $this->db->connection();
    }

    // GETTER / SETTER
    public function value($key, $value = null) {
        if ($key === null) {
            throw new Exception("Key should not be null");
        }

        if ($value !== null) {
            $this->data[$key] = $value;
            return $this;
        }

        return $this->data[$key] ?? null;
    }

    // LOAD SINGLE ROW
    public function load($value, $column = null) {
        $column = $column ?? $this->primaryKey;

        $value = $this->db->escape($value);

        $query = "SELECT * FROM {$this->tableName} WHERE {$column} = '{$value}' LIMIT 1";

        $row = $this->db->fetchRow($query);

        if ($row) {
            $this->data = $row;
            return $this;
        }

        return false;
    }

    public function insert() {
        if (empty($this->data)) {
            return false;
        }

        // AUTO created_date
        if (!isset($this->data['created_date'])) {
            $this->data['created_date'] = date('Y-m-d H:i:s');
        }

        $columns = [];
        $values  = [];

        foreach ($this->data as $key => $value) {
            $columns[] = $key;
            $values[]  = "'" . $this->db->escape($value) . "'";
        }

        $columns = implode(",", $columns);
        $values  = implode(",", $values);

        $query = "INSERT INTO {$this->tableName} ($columns) VALUES ($values)";

        $id = $this->db->insert($query);

        if ($id) {
            $this->data[$this->primaryKey] = $id;
            return $this;
        }

        return false;
    }

    // UPDATE
    public function update() {
        if (!isset($this->data[$this->primaryKey])) {
            return false;
        }

        $id = (int)$this->data[$this->primaryKey];
        $data = $this->data;

        unset($data[$this->primaryKey]);

        // AUTO updated_date
        $data['updated_date'] = date('Y-m-d H:i:s');

        $set = [];

        foreach ($data as $key => $value) {
            $value = $this->db->escape($value);
            $set[] = "{$key} = '{$value}'";
        }

        $set = implode(",", $set);

        $query = "UPDATE {$this->tableName} SET {$set} WHERE {$this->primaryKey} = {$id}";

        return $this->db->update($query);
    }


    public function save() {
        if (empty($this->data[$this->primaryKey])) {
            unset($this->data[$this->primaryKey]);
            return $this->insert();
        }
        return $this->update();
    }

    public function delete() {
        if (!isset($this->data[$this->primaryKey])) {
            return false;
        }

        $id = (int)$this->data[$this->primaryKey];

        $query = "DELETE FROM {$this->tableName} WHERE {$this->primaryKey} = {$id}";

        return $this->db->delete($query);
    }

    public function fetchAll() {
        $query = "SELECT * FROM {$this->tableName}";
        return $this->db->fetchAll($query);
    }
}
