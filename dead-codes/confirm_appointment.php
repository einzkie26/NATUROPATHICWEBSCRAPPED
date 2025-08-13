<?php
session_start();
include '../database/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $appointment_id = $_POST['appointment_id'];
    $confirmed_at = date("Y-m-d H:i:s");

    $sql = "UPDATE appointments SET status = 'Confirmed', confirmed_at = ? WHERE appointment_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $confirmed_at, $appointment_id);

    if ($stmt->execute()) {
        header("Location: ../index.php");
        exit();
    } else {
        echo "Error updating appointment: " . $conn->error;
    }

    $query = "UPDATE appointments SET status = 'Confirmed' WHERE appointment_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $appointment_id);

    if ($stmt->execute()) {
        $_SESSION["success"] = "Appointment confirmed successfully!";
    } else {
        $_SESSION["error"] = "Error confirming appointment: " . $conn->error;
    }

    $stmt->close();
    $conn->close();
    
    header("Location: ../index.php"); 
    exit();
}
?>
