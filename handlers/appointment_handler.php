<?php
include '../database/db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $patient_id = $_POST['patient_id'];
    $doctor_id = $_POST['doctor_id'];
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];

    if (empty($patient_id) || empty($doctor_id) || empty($appointment_date) || empty($appointment_time)) {
        $_SESSION['error'] = "All fields are required!";
        header("Location: ../appointments.php");
        exit();
    }

    $stmt = $conn->prepare("SELECT appointment_id FROM appointments WHERE patient_id = ? AND status IN ('Pending', 'Confirmed')");
    $stmt->bind_param("i", $patient_id);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $_SESSION['error'] = "This patient already has an active appointment!";
        $stmt->close();
        header("Location: ../appointments.php");
        exit();
    }
    $stmt->close();

    $stmt = $conn->prepare("CALL ScheduleAppointment(?, ?, ?, ?)");
    $stmt->bind_param("iiss", $patient_id, $doctor_id, $appointment_date, $appointment_time);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Appointment successfully booked!";
    } else {
        $_SESSION['error'] = "Error booking appointment: " . $conn->error;
    }

    $stmt->close();
    header("Location: ../appointments.php");
} else {
    $_SESSION['error'] = "Invalid request!";
    header("Location: ../appointments.php");
}

$conn->close();
?>
