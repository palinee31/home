<?php
$servername = "mysql";   // ชื่อ service mysql ใน docker-compose
$username = "test";       // ต้องตรงกับ MYSQL_USER
$password = "test1234";   // ต้องตรงกับ MYSQL_PASSWORD
$dbname = "test";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "";
?>
