<?php
session_start();
include '../database/db.php';
include '../log_action.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $appointment_id = $_POST["appointment_id"];
    $amount = $_POST["amount"];
    $payment_method = $_POST["payment_method"];
    $logged_by = $_SESSION['user_id'];

    $stmt = $conn->prepare("CALL ProcessPayment(?, ?, ?)");
    if (!$stmt) {
        die("Error preparing statement: " . $conn->error);
    }

    $stmt->bind_param("ids", $appointment_id, $amount, $payment_method);
    if (!$stmt->execute()) {
        die("Error executing stored procedure: " . $stmt->error);
    }

    $stmt->store_result();
    $stmt->bind_result($receipt_no);
    $stmt->fetch();
    $stmt->close();
    $conn->close();

    $logFile = "../logs/payments_" . date("Y-m-d") . ".txt";
    $logData = "Payment Record - " . date("Y-m-d H:i:s") . "\n";
    $logData .= "Appointment ID: $appointment_id | Processed By: User ID $logged_by\n";
    $logData .= "------------------------------------------------------\n";
    $logData .= "Amount: PHP $amount | Payment Method: $payment_method\n";
    $logData .= "Receipt No: $receipt_no\n";
    $logData .= "------------------------------------------------------\n";

    file_put_contents($logFile, $logData, FILE_APPEND);

    $_SESSION["success"] = "Payment successful! Receipt No: " . $receipt_no;
    header("Location: ../receipt.php?receipt_no=" . urlencode($receipt_no));
    exit();
}
?>
