<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "workforsrilanka";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!defined('BASE_URL')) {
    define('BASE_URL', '/workforsrilanka2');
}
?>
