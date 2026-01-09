<?php
require_once __DIR__ . '/auth_check.php';
if (!isset($_SESSION['is_manager']) || $_SESSION['is_manager'] !== true) {
    header("Location: home.php");
    exit();
}
?>