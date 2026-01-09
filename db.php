<?php
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'school_db';
$port = 3306;
$socket = '/opt/lampp/var/mysql/mysql.sock';

$conn = mysqli_init();
$conn->real_connect($host, $user, $password, $database, $port, $socket);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

?>

