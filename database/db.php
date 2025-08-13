<?php
date_default_timezone_set('Asia/Manila');
$host = "localhost";    
$user = "root";
$pass = "";
$db = "naturopathic";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}