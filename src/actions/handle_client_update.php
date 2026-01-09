<?php
require_once __DIR__ . '/../config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $client_id = $_POST['client_id'];
    $client_name = $_POST['client_name'];
    $phone_number = $_POST['phone_number'];
    $project_location = $_POST['project_location'];
    $project_name = $_POST['project_name'];
    $unit_area = $_POST['unit_area'] ?: null;
    $the_role = $_POST['the_role'];
    $receiving = $_POST['receiving'];
    $unit_price = $_POST['unit_price'] ?: null;
    $down_payment = $_POST['down_payment'] ?: null;
    $installment = $_POST['installment'];
    $installment_amount = $_POST['installment_amount'] ?: null;
    $visit = $_POST['visit'];
    $call_outcome = $_POST['call_outcome'];
    $visit_outcome = $_POST['visit_outcome'];
    $final_status = $_POST['final_status'];
    $event_title = $_POST['event_title'];
    $event_date = !empty($_POST['event_date']) ? $_POST['event_date'] : null;
    $event_time = !empty($_POST['event_time']) ? $_POST['event_time'] : null;
    $note = $_POST['note'];
    $sql = "UPDATE clients SET 
                client_name = ?, 
                phone_number = ?, 
                project_location = ?, 
                project_name = ?, 
                unit_area = ?, 
                the_role = ?, 
                receiving = ?, 
                unit_price = ?, 
                down_payment = ?, 
                installment = ?, 
                installment_amount = ?, 
                visit = ?, 
                call_outcome = ?, 
                visit_outcome = ?, 
                final_status = ?, 
                event_title = ?,
                event_date = ?, 
                event_time = ?, 
                note = ?
            WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "ssssisssssdsssssssii", 
        $client_name,
        $phone_number,
        $project_location,
        $project_name,
        $unit_area,
        $the_role,
        $receiving,
        $unit_price,
        $down_payment,
        $installment,
        $installment_amount,
        $visit,
        $call_outcome,
        $visit_outcome,
        $final_status,
        $event_title,
        $event_date,
        $event_time,
        $note,
        $client_id
    );
    if ($stmt->execute()) {
       
        header("Location: ../../public/clients_dashboard.php?status=update_success");
    } else {
        
        echo "Error updating record: " . $conn->error;
    }

    $stmt->close();
    $conn->close();
}
?>