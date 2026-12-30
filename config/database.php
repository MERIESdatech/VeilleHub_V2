<?php
class database {
  private $dsn = 'mysql:host=127.0.0.1;port=3309;dbname=veillehub;charset=utf8mb4';
  private $username = 'root';
  private $password = 'root';
  private $pdo;

  public function __construct(){

  try{
    $this->pdo = new PDO(
      $this->dsn,
      $this->username,
      $this->password,
      [
        PDO :: ATTR_ERRMODE => PDO :: ERRMODE_EXCEPTION,
        PDO :: ATTR_DEFAULT_FETCH_MODE => PDO :: FETCH_ASSOC
      ]
    );
  }catch(PDOException $e){
    die('connexion impossible' .$e->getMessage());
  }
  }

  public function getconnexion(){
    return $this->pdo;
  }
}
