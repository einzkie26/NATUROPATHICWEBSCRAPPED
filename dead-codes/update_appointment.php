<?php
include '../database/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $appointment_id = $_POST['appointment_id'];
    $patient_id = $_POST['patient_id'];
    $doctor_id = $_POST['doctor_id'];
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];
    $status = $_POST['status'];

    $query = "UPDATE appointments SET 
              patient_id = ?, doctor_id = ?, appointment_date = ?, appointment_time = ?, status = ?
              WHERE appointment_id = ?";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("iisssi", $patient_id, $doctor_id, $appointment_date, $appointment_time, $status, $appointment_id);

    if ($stmt->execute()) {
        echo "<script>alert('Appointment Updated Successfully!'); window.location.href = '../index.php';</script>";
    } else {
        echo "<script>alert('Error updating appointment');</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
