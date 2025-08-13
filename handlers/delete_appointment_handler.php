<?php
include '../database/db.php';
session_start();

if (isset($_GET['id'])) {
    $appointment_id = $_GET['id'];
    $stmt = $conn->prepare("UPDATE appointments SET status = 'Cancelled' WHERE appointment_id = ?");
    $stmt->bind_param("i", $appointment_id);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Appointment successfully cancelled!";
    } else {
        $_SESSION['error'] = "Error cancelling appointment: " . $conn->error;
    }

    $stmt->close();
    header("Location: ../appointments.php");
    exit();
} else {
    $_SESSION['error'] = "Invalid request!";
    header("Location: ../appointments.php");
    exit();
}

$conn->close();
?>
