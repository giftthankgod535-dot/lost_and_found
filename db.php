<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "lost_and_found";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Connection failed: ". mysql_connnect_error());
}
?>