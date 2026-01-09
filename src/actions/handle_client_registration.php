<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../auth/auth_check.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $client_name = trim($_POST['client_name']);
    $phone_number = trim($_POST['phone_number']);
    $project_location = $_POST['project_location'];
    $project_name = trim($_POST['project_name']);
    $unit_area = !empty($_POST['unit_area']) ? (int)$_POST['unit_area'] : null;
    $the_role = $_POST['the_role'];
    $receiving = $_POST['receiving'];
    $unit_price = !empty($_POST['unit_price']) ? (float)$_POST['unit_price'] : null;
    $down_payment = !empty($_POST['down_payment']) ? (float)$_POST['down_payment'] : null;
    $installment = $_POST['installment'];
    $installment_amount = !empty($_POST['installment_amount']) ? (float)$_POST['installment_amount'] : null;
    $visit = $_POST['visit'];
    $call_outcome = $_POST['call_outcome'];
    $visit_outcome = $_POST['visit_outcome'];
    $final_status = trim($_POST['final_status']);
    $event_title = trim($_POST['event_title']);
    $event_date = !empty($_POST['event_date']) ? $_POST['event_date'] : null;
    $event_time = !empty($_POST['event_time']) ? $_POST['event_time'] : null;
    $note = trim($_POST['note']);
    $user_id = $_SESSION['user_id'];

    if (empty($client_name) || empty($phone_number)) {
        header("Location: ../../public/client_registration.php?error=required_fields");
        exit();
    }

    $sql = "INSERT INTO clients (user_id, client_name, phone_number, project_location, project_name, unit_area, the_role, receiving, unit_price, down_payment, installment, installment_amount, visit, call_outcome, visit_outcome, final_status, event_title, event_date, event_time, note) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isssisssddssssssssss", 
        $user_id, $client_name, $phone_number, $project_location, $project_name, 
        $unit_area, $the_role, $receiving, $unit_price, $down_payment, 
        $installment, $installment_amount, $visit, $call_outcome, $visit_outcome, 
        $final_status, $event_title, $event_date, $event_time, $note
    );

    if ($stmt->execute()) {
        header("Location: ../../public/clients_dashboard.php?status=client_added");
        exit();
    } else {
         header("Location: ../../public/client_registration.php?error=add_failed");
         exit();
    }
}
?>