<?php
require "config.php";

if (isset($_POST["logout"])) { unset($_SESSION["admin"]); }

if (!isset($_SESSION["admin"])) {
  header("Location: login.php");
  exit();
} ?>
<!DOCTYPE html>
<html>
  <head>
    <title>Hotel Admin Dashboard</title>
    <meta charset="utf-8">
    <meta name="robots" content="noindex">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.5">
    <link rel="stylesheet" href="admin.css">
  </head>
  <body>
    <div id="pgside">
      <form id="pguser" method="post" onclick="if(confirm('Sign Off?')){this.submit();}">
        <input type="hidden" name="logout" value="1">
        <div class="txt">
          <div id="pgusername"><?=htmlspecialchars($_SESSION["admin"]["user_name"])?></div>
          <div id="pguseracct">Admin | Logout</div>
        </div>
      </form>
      <a href="dashboard.php" class="<?=basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'current' : ''?>">
        <i class="ico">&#127968;</i>
        <i class="txt">Dashboard</i>
      </a>
      <a href="reservations.php" class="<?=basename($_SERVER['PHP_SELF']) == 'reservations.php' ? 'current' : ''?>">
        <i class="ico">&#128716;</i>
        <i class="txt">Reservations</i>
      </a>
      <a href="housekeeping.php" class="<?=basename($_SERVER['PHP_SELF']) == 'housekeeping.php' ? 'current' : ''?>">
        <i class="ico">&#128722;</i>
        <i class="txt">Housekeeping</i>
      </a>
      <a href="roomservice.php" class="<?=basename($_SERVER['PHP_SELF']) == 'roomservice.php' ? 'current' : ''?>">
        <i class="ico">&#127869;</i>
        <i class="txt">Room Service</i>
      </a>
      <a href="spa.php" class="<?=basename($_SERVER['PHP_SELF']) == 'spa.php' ? 'current' : ''?>">
        <i class="ico">&#128132;</i>
        <i class="txt">Spa Bookings</i>
      </a>
      <a href="users.php" class="<?=basename($_SERVER['PHP_SELF']) == 'users.php' ? 'current' : ''?>">
        <i class="ico">&#128100;</i>
        <i class="txt">Users</i>
      </a>
    </div>

    <main id="pgmain">
