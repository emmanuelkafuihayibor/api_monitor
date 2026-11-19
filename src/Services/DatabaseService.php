<?php
 require_once(__DIR__.'/../../config/SecretsParser.php');
 require_once(__DIR__.'/../Services/Session.php');
 require_once(__DIR__.'/../Core/Helpers.php');


class DatabaseService extends SecretsParser{

public $table = "";


public function __construct(){
    return $this->pdo();
}


  public static function connect(){
      $secrets = Self::get_database_secrets();
      $host = $secrets['DB_HOST'];
      $port = $secrets['DB_PORT'];
      $user = $secrets['DB_USER'];
      $password = $secrets['DB_USER_PWD'];
      $dbname = $secrets['DB_NAME'];

      try {
          $dsn = "pgsql:host=$host;port=$port;dbname=$dbname";
          $pdo = new PDO($dsn, $user, $password);
          // Set error mode to exception
          $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
          return $pdo;
      } catch (PDOException $e) {
          echo "Connection failed: " . $e->getMessage();
          exit;
      }
  }


 public function pdo()
    {
        return self::connect();
    }






  public function query_engine($sql, $params = [])
    {
        $statement = $this->pdo()->prepare($sql);
        $statement->execute($params);
        return $statement;
    }



    public function find_all()
    {
        $sql = "SELECT * FROM {$this->table}";
        return $this->query_engine($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find_by_id($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id";
        return $this->query_engine($sql, ['id' => (int) $id])->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find_particular_column($column, $value)
    {
        if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $column) || !preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $this->table)) {
            throw new InvalidArgumentException('Invalid database identifier.');
        }

        $sql = "SELECT * FROM {$this->table} WHERE {$column} = :value";
        return $this->query_engine($sql, ['value' => $value])->fetchAll(PDO::FETCH_ASSOC);
    }




}