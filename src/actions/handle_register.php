<?php
require_once __DIR__ . '/../config.php';

// إظهار الأخطاء عشان لو في حاجة تظهر لينا
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // 1. التأكد إن مفيش خانات فاضية
    if (empty($username) || empty($password) || empty($confirm_password)) {
        header("Location: ../../public/register.php?error=empty_fields");
        exit();
    }

    // *** (هنا كان كود المنع وأنا شيلته خلاص) ***

    // 2. التأكد من تطابق الباسورد
    if ($password !== $confirm_password) {
        header("Location: ../../public/register.php?error=password_mismatch");
        exit();
    }

    // 3. التأكد إن الاسم مش متاخد قبل كده في الداتا بيز
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
    if (!$stmt) {
        die("خطأ في الاتصال بقاعدة البيانات (check table 'users'): " . $conn->error);
    }
    
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        // لو الاسم موجود أصلاً
        header("Location: ../../public/register.php?error=username_taken");
        exit();
    }
    $stmt->close();

    // 4. تشفير الباسورد وإضافته للداتا بيز
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);
    
    $insert_stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    if (!$insert_stmt) {
         die("خطأ في جملة الإضافة Insert: " . $conn->error);
    }

    $insert_stmt->bind_param("ss", $username, $hashed_password);

    if ($insert_stmt->execute()) {
        // نجح التسجيل!
        header("Location: ../../public/login.php?status=registration_success");
        exit();
    } else {
        die("خطأ أثناء الحفظ: " . $insert_stmt->error);
    }

    $insert_stmt->close();
    $conn->close();
}
?>