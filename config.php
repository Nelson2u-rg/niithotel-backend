<?php
class Admin {
  private $pdo = null;
  private $stmt = null;
  public $error = "";
  
  function __construct () {
    $this->pdo = new PDO(
      "mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=".DB_CHARSET,
      DB_USER, DB_PASSWORD, [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
  }

  function __destruct () {
    if ($this->stmt !== null) { $this->stmt = null; }
    if ($this->pdo !== null) { $this->pdo = null; }
  }

  function query ($sql, $data=null) : void {
    $this->stmt = $this->pdo->prepare($sql);
    $this->stmt->execute($data);
  }

  function fetchAll ($sql, $data=null) {
    $this->query($sql, $data);
    return $this->stmt->fetchAll();
  }

  function fetch ($sql, $data=null) {
    $this->query($sql, $data);
    return $this->stmt->fetch();
  }

  function fetchValue ($sql, $data=null) {
    $this->query($sql, $data);
    $result = $this->stmt->fetch();
    return $result ? reset($result) : 0;
  }

  function rowCount ($sql, $data=null) {
    $this->query($sql, $data);
    return $this->stmt->rowCount();
  }

  function get ($id) {
    $this->query(sprintf("SELECT * FROM `users` WHERE `%s`=?",
      is_numeric($id) ? "user_id" : "user_email"
    ), [$id]);
    return $this->stmt->fetch();
  }

  function save ($name, $email, $password, $id=null) {
    $sql = $id==null
      ? "INSERT INTO `users` (`user_name`, `user_email`, `user_password`) VALUES (?,?,?)"
      : "UPDATE `users` SET `user_name`=?, `user_email`=?, `user_password`=? WHERE `user_id`=?" ;
    $data = [$name, $email, password_hash($password, PASSWORD_DEFAULT)];
    if ($id!=null) { $data[] = $id; }

    $this->query($sql, $data);
    return true;
  }

  function verify ($email, $password) {
    $user = $this->get($email);
    $pass = is_array($user);

    if ($pass) { $pass = password_verify($password, $user["user_password"]); }

    if ($pass) {
      foreach ($user as $k=>$v) { $_SESSION["admin"][$k] = $v; }
      unset($_SESSION["admin"]["user_password"]);
    }

    if (!$pass) { $this->error = "Invalid email/password"; }
    return $pass;
  }
}

define("DB_HOST", "localhost");
define("DB_NAME", "hoteln");
define("DB_CHARSET", "utf8mb4");
define("DB_USER", "root");
define("DB_PASSWORD", "");

session_start();
$_ADM = new Admin();