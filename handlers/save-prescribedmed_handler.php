<?php
session_start();
include '../database/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $appointment_id = $_POST['appointment_id'];
    $prescribed_by = $_POST['prescribed_by'];
    $medicine_data = json_decode($_POST['medicine_data'], true);

    if (empty($medicine_data)) {
        $_SESSION['error'] = "No medicines added.";
        header("Location: prescribe_medicine.php?appointment_id=$appointment_id");
        exit();
    }

    $logFile = "../logs/prescribed_medicines_" . date("Y-m-d") . ".txt";
    $logData = "Prescription Record - " . date("Y-m-d H:i:s") . "\n";
    $logData .= "Appointment ID: $appointment_id | Prescribed By: User ID $prescribed_by\n";
    $logData .= "------------------------------------------------------\n";

    foreach ($medicine_data as $medicine) {
        $medicine_name = $medicine['medicine_name'];
        $dosage = $medicine['dosage'];
        $quantity = $medicine['quantity'];
        $instructions = $medicine['instructions'];

        $query = "CALL PrescribeMedicine(?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("issisi", $appointment_id, $medicine_name, $dosage, $quantity, $instructions, $prescribed_by);
        $stmt->execute();

        $logData .= "Medicine: $medicine_name | Dosage: $dosage | Quantity: $quantity\n";
        $logData .= "Instructions: $instructions\n";
        $logData .= "------------------------------------------------------\n";
    }

    file_put_contents($logFile, $logData, FILE_APPEND);

    $_SESSION['message'] = "Prescription saved successfully!";
    header("Location: ../reports.php");
    exit();
}
?>
