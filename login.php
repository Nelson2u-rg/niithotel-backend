<?php
require "config.php";

if (count($_POST)!=0) {
  $_ADM->verify($_POST["email"], $_POST["password"]);
}

if (isset($_SESSION["admin"])) {
  header("Location: dashboard.php");
  exit();
} ?>
<!DOCTYPE html>
<html>
  <head>
    <title>Admin Login</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.5">
    <link rel="stylesheet" href="login.css">
  </head>
  <body>
    <?php
    if ($_ADM->error!="") { echo "<div class='error'>".$_ADM->error."</div>"; }
    ?>
    <form method="post">
      <h1>ADMIN LOGIN</h1>
      <label>Email</label>
      <input type="email" name="email" required>
      <label>Password</label>
      <input type="password" name="password" required>
      <input type="submit" value="Login">
    </form>
  </body>
</html>