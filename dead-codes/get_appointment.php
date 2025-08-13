<?php
include '../database/db.php';

if (isset($_GET['appointment_id'])) {
    $appointment_id = $_GET['appointment_id'];
    $query = "SELECT * FROM appointments WHERE appointment_id = $appointment_id";
    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        echo json_encode($result->fetch_assoc() + ["success" => true]);
    } else {
        echo json_encode(["success" => false]);
    }
}

$conn->close();
?>
