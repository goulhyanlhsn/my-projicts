<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "xlaz_db";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
  die("Database error");
}
