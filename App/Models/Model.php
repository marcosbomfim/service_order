<?php

// Foi abstraido as classes de modelos, de uma forma que seja possivél utilizar consultas comuns para outros modelos, 
// melhorando a forma de se inscrever as querys. 

namespace App\Models;
use App\Connection;

abstract class Model
{
    protected \PDO $conn; 

    protected $table; // precisa ser definido na classe filha;
    protected $fillable; // array[] com o nome das colunas a serem submetidas
    protected $hiddens; // esconde colunas caso implementado, como password e outros campos sensíveis.
    private $attrs;
    private $query = 'SELECT * ';
    private $values = [];
    private $result;
    private $join;
    private $columnsOrderBy=[];
    private $order;
    public function __construct()
    {
        $this->conn = Connection::createConnection(); //recebe a conexão com o banco
    }

    public function all() // recupera todos os registros de uma tablela
    {
        $query = "SELECT * FROM $this->table";
        return $this->conn->query($query)->fetchAll(\PDO::FETCH_ASSOC);
    }
    public function create(Array $values)
    {
        $orderedValues = [];
        foreach ($this->fillable as $field) {
            $orderedValues[$field] = $values[$field] ?? null; 
        }
        $fields = implode(', ', $this->fillable);
        $binds = array_map(function ($field) {
            return ":$field";
        }, array_keys($orderedValues));

        $fieldsBind = implode(', ', $binds);
        $query = "INSERT INTO {$this->table} ($fields) VALUES ($fieldsBind)";
        $stmt = $this->conn->prepare($query);
        // return $query;
        foreach($values as $key => $value){
            $stmt->bindValue(":$key", $value);
        }
        $stmt->execute();

        return $this->conn->lastInsertId();
    }
    public function selectAttributes(Array $attrs = [])
    {
        if($attrs){
            $this->attrs = 'SELECT '. implode(', ', $attrs). " from $this->table ";
            return $this;
        }
        $this->attrs = 'SELECT * '. " from $this->table ";
        return $this;
    }
    private function getBindValue()
    {
        $stmt = $this->conn->prepare($this->query);

        foreach($this->values as $v){
            $column = $v['column'];
            $value = $v['value'];

            $stmt->bindValue(":$column", $value);
        }
        $stmt->execute();
        $this->result = $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    private function getQueryWhere(){

        $this->query = ($this->attrs != '') ? $this->attrs : $this->query. "from $this->table ";
        $this->query .= $this->join;

        foreach($this->values as $key => $v){

            if($key === 0){
         
                $this->query .= ' WHERE '; 
            }else{
                  $this->query .= ' AND ';
            }
            $this->query .= $v['column']." ". $v['op']." ". ' :'.$v['column'];
        }
        return $this;
    }
    public function where($column, $op, $value)
    {
        $query = array('column' => $column, 'op' => $op, 'value' => $value);
        array_push($this->values, $query);
        return $this;
    }
    public function join($table, $primaryKey, $foreinKey)
    {
        $this->join .= 'JOIN '.$table.' ON '.$this->table.'.'.$primaryKey.' = '.$table.'.'.$foreinKey.' ';
        return $this;
    }
    private function getOrderBy()
    {
        if(count($this->columnsOrderBy) === 0 || $this->order === ''){
            return '';
        }
        $columnsString = implode(',', $this->columnsOrderBy);

        $this->query .= ' ORDER BY '.$columnsString.' '.$this->order;

    }
    public function orderBy($columns, $order){
        $this->columnsOrderBy = $columns;
        $this->order = $order;
       
        return $this;
    }
    public function beginTransaction()
    {
        $this->conn->beginTransaction();
    }
    public function commit()
    {
        $this->conn->commit();
    }
    public function rollBack()
    {
        $this->conn->rollBack();
    }
    public function get()
    {
       
        $this->getQueryWhere();
        $this->getOrderBy();
        $this->getBindValue();
        return $this->result;
    }
}