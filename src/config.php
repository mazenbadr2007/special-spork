<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


define('BASE_URL', '/CRM/public'); 

$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';      // في الـ XAMPP الباسورد بيكون فاضي افتراضياً
$db_name = 'crm_system';   // ده نفس الاسم اللي عملناه في كود الـ SQL فوق

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>