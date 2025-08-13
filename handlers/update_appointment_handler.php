<?php
include '../database/db.php';
session_start();

if (isset($_GET['id']) && isset($_GET['status'])) {
    $appointment_id = $_GET['id'];
    $status = $_GET['status'];
    
    if ($status == 'Confirmed') {
        $stmt = $conn->prepare("UPDATE appointments SET status = ?, confirmed_at = NOW() WHERE appointment_id = ?");
    } else {
        $stmt = $conn->prepare("UPDATE appointments SET status = ?, confirmed_at = NULL WHERE appointment_id = ?");
    }

    $stmt->bind_param("si", $status, $appointment_id);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Appointment status updated successfully!";
    } else {
        $_SESSION['error'] = "Failed to update status!";
    }

    $stmt->close();
    header("Location: ../appointments.php");
    exit();
} else {
    $_SESSION['error'] = "Invalid request!";
    header("Location: ../appointments.php");
}

$conn->close();
?>
