<?php declare(strict_types=1);
  class Model{
    private $db_server = 'localhost';
    private $db_user = DB_USER;
    private $db_password = DB_PASS;
    private $db_name = DB_NAME;

    protected string $table = 'users';

    public function db(): \PDO{
      $dsn = "mysql:host=$this->db_server;dbname=$this->db_name";
      $options = [
          \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
          \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_OBJ
      ];
      return new \PDO($dsn, $this->db_user, $this->db_password, $options);
    }

    protected function query(string $sql, array $data = [], bool $id = false){
      // prnt([$sql, $data], __FILE__, __LINE__);
      $con = $this->db();
      $stmt = $con->prepare($sql);
      $stmt->execute($data);
      if($id){
        return $con->lastInsertId();
      }
      return $stmt;
    }

    protected function insert(array $data): bool|string{
      $placeHolder = ':';
      $column = implode(', ', array_keys($data));
      $placeHolder .= implode(', :', array_keys($data));      
      $sql = "INSERT INTO $this->table ($column) VALUES ($placeHolder)";
      return $this->query($sql, $data, true);
    }

    protected function read(array $column = [], array $where = [], array $not = []): PDOStatement{
      $column = empty($column) ? '*' : implode(', ', $column);
      $whereClause = '';
      $data = [];
      if(!empty($where)){
        $whereClause = "WHERE ".array_keys($where)[0]." = :".array_keys($where)[0];
        $data = $where;
      }      
      else if(!empty($not)){
        $whereClause = "WHERE ".array_keys($not)[0]." != :".array_keys($not)[0];
        $data = $not;
      }
      $sql = "SELECT $column FROM $this->table $whereClause";
      $stmt = $this->query($sql, $data);
      return $stmt;
    }

    protected function readAll(array $column = [], array $order = [], int $limit = 0, int $offset = 0, array $where = [], array $not = []){
      $column = empty($column) ? '*' : implode(', ', $column);
      $whereClause = '';
      $data = [];
      if(!empty($where)){
        $whereClause = "WHERE ".array_keys($where)[0]." = :".array_keys($where)[0];
        $data = $where;
      }      
      else if(!empty($not)){
        $whereClause = "WHERE ".array_keys($not)[0]." != :".array_keys($not)[0];
        $data = $not;
      }
      $orderBy = "";
      if(!empty($order)){
        $orderBy = "ORDER BY ".array_keys($order)[0]." ".$order[array_keys($order)[0]];
      }
      $limitClause = '';
      if($limit > 0){
        $limitClause = "LIMIT $offset, $limit";
      }
      $sql = "SELECT $column FROM $this->table $whereClause $orderBy $limitClause";
      return $this->query($sql, $data)->fetchAll();
    }

    protected function update(array $columns, array $where){
      $column = '';
      foreach($columns as $key => $value){
        $column .= $key." = :".$key.", ";
      }
      $whereClause = "WHERE ".array_keys($where)[0]." = :".array_keys($where)[0];
      $data = array_merge($columns, $where);
      $column = trim($column, ", ");
      $sql = "UPDATE $this->table SET $column $whereClause";
      return $this->query($sql, $data)->rowCount();
    }

    protected function delete(string $where, array $data = []): bool|int{
      if(!empty($where)){
        return $this->query("DELETE FROM $this->table $where", $data)->rowCount();
      }
      return false;
    }

    public function checkDuplicate(string $column, mixed $value, mixed $except = null){
      $data = [$column => $value];
      $exceptClause = '';
      if($except !== null){
        $exceptClause = "AND ".array_keys($except)[0]." != :".array_keys($except)[0];
        $data = array_merge($data, $except);
      }
      
      $sql = "SELECT * FROM {$this->table} WHERE {$column} = :{$column} $exceptClause";
      // prnt([$sql, $data], __FILE__, __LINE__, true);
      if($this->query($sql, $data)->rowCount() > 0){
        return true;
      }
      return false;
    }
  }