<?php
include '../database/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $appointment_id = $_POST['appointment_id'];
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];

    $sql = "UPDATE appointments SET appointment_date = ?, appointment_time = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $appointment_date, $appointment_time, $appointment_id);

    if ($stmt->execute()) {
        header("Location: ../index.php?success=Appointment updated");
    } else {
        header("Location: ../index.php?error=Update failed");
    }

    $stmt->close();
    $conn->close();
}
?>
