<?php
include '../database/db.php';

if (isset($_GET['appointment_id'])) {
    $appointment_id = $_GET['appointment_id'];

    $query = "DELETE FROM appointments WHERE appointment_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $appointment_id);

    if ($stmt->execute()) {
        echo "Appointment Deleted Successfully!";
    } else {
        echo "Error deleting appointment.";
    }

    $stmt->close();
}

$conn->close();
?>
