<?php
session_start();
include '../database/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $appointment_id = $_POST['appointment_id'];
    $medicine_name = $_POST['medicine_name'];
    $dosage = $_POST['dosage'];
    $quantity = $_POST['quantity'];
    $instructions = $_POST['instructions'];
    $prescribed_by = $_POST['prescribed_by'];
    $date_prescribed = $_POST['date_prescribed'];

    $query = "INSERT INTO prescribed_medicine (appointment_id, medicine_name, dosage, quantity, instructions, prescribed_by, date_prescribed) 
              VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($query);
    $stmt->bind_param("issisis", $appointment_id, $medicine_name, $dosage, $quantity, $instructions, $prescribed_by, $date_prescribed);

    if ($stmt->execute()) {
        $receipt_content = "
        ==============================
               Prescription Receipt
        ==============================
        Patient Name  : $appointment_id
        Medicine      : $medicine_name
        Dosage        : $dosage
        Quantity      : $quantity
        Instructions  : $instructions
        Prescribed By : Dr. $prescribed_by
        Date          : $date_prescribed
        ==============================
        ";

        $directory = "../log_files/prescriptions/";
        if (!is_dir($directory)) {
            mkdir($directory, 0777, true);
        }

        $filename = $directory . "prescription_$appointment_id.txt";

        // Save to file
        file_put_contents($filename, $receipt_content);

        echo "<script>
                alert('Prescription saved successfully! Receipt generated.');
                window.location.href='../index.php'; 
              </script>";
    } else {
        echo "<script>alert('Error saving prescription.');</script>";
    }

    $stmt->close();
    $conn->close();
}
?>