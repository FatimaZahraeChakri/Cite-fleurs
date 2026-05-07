<?php
$servername = 'localhost';
$username = 'root';
$password = '';
$dbname = 'flower_db';

$conn = mysqli_connect($servername, $username, $password, $dbname);
if (!$conn) {
	error_log('Database connection failed: ' . mysqli_connect_error());
	die('Database connection error');
}

?>