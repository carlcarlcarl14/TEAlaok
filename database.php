<?php

$hostname = "localhost";
$dbUsername = "root";
$dbPassword = "";
$dbName = "tealaok_db";

$conn = mysqli_connect($hostname, $dbUsername, $dbPassword, $dbName);

if (!$conn) {
   die("Something went wrong");
}

?>
