<?php
require_once __DIR__ . '/../config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        header("Location: ../../public/login.php?error=empty_fields");
        exit();
    }

    $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];

            
            if (strtolower($user['username']) === 'managercrm') {
                $_SESSION['is_manager'] = true;
            } else {
                $_SESSION['is_manager'] = false;
            }

            
            header("Location: ../../public/home.php");
            exit();
        }
    }
    
    header("Location: ../../public/login.php?error=invalid_credentials");
    exit();
}
?>