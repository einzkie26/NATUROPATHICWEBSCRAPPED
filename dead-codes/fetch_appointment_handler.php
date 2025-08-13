<?php
include '../database/db.php';

$sql = "SELECT a.id, p.full_name AS patient, u.fullname AS doctor, a.appointment_date, a.appointment_time, a.status
        FROM appointments a
        JOIN patients p ON a.patient_id = p.id
        JOIN users u ON a.doctor_id = u.user_id
        ORDER BY a.appointment_date DESC, a.appointment_time DESC";

$result = $conn->query($sql);

$appointments = [];
while ($row = $result->fetch_assoc()) {
    $appointments[] = $row;
}

echo json_encode($appointments);
?>
