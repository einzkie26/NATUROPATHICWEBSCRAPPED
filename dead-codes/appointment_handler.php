<?php
session_start();
include '../database/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $patient_id = $_POST['patient_id'] ?? null;
    $doctor_id = $_POST['doctor_id'] ?? null;
    $appointment_date = $_POST['appointment_date'] ?? null;
    $appointment_time = $_POST['appointment_time'] ?? null;
    $formattedTime = $appointment_date . ' ' . $appointment_time . ':00';

    if (!$patient_id || !$doctor_id || !$appointment_date || !$appointment_time) {
        echo "Error: Missing form fields!";
        exit();
    }

    $checkQuery = "SELECT * FROM appointments WHERE doctor_id = ? AND appointment_date = ? AND appointment_time = ?";
    $stmt = $conn->prepare($checkQuery);
    $stmt->bind_param("iss", $doctor_id, $appointment_date, $appointment_time);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "This slot is already booked! Choose another time.";
    } else {
        $sql = "INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, status) 
        VALUES (?, ?, ?, ?, 'Pending')";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iiss", $patient_id, $doctor_id, $appointment_date, $formattedTime);

        if ($stmt->execute()) {
            $_SESSION["success"] = "Appointment scheduled successfully!";
            header("Location: ../index.php");
            exit();
        } else {
            echo "Database error: " . $conn->error;
        }
    }

    $stmt->close();
    $conn->close();
}
?>
