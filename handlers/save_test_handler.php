<?php
session_start();
include '../database/db.php';
include '../log_action.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $appointment_id = $_POST["appointment_id"];
    $selected_tests = $_POST["selected_tests"] ?? [];
    $test_items = $_POST["test_items"];
    $remarks = $_POST["remarks"];
    $result_date = date("Y-m-d");
    $logged_by = $_SESSION['user_id'];

    if (empty($selected_tests)) {
        $_SESSION["error"] = "No tests selected.";
        header("Location: ../test_results.php?appointment_id=" . $appointment_id);
        exit();
    }

    $stmt = $conn->prepare("CALL SaveTestResult(?, ?, ?, ?)");

    if (!$stmt) {
        die("Error preparing statement: " . $conn->error);
    }

    $logFile = "../logs/test_results_" . date("Y-m-d") . ".txt";
    $logData = "Test Results Record - " . date("Y-m-d H:i:s") . "\n";
    $logData .= "Appointment ID: $appointment_id | Logged By: User ID $logged_by\n";
    $logData .= "------------------------------------------------------\n";

    foreach ($selected_tests as $index) {
        $test_item = $test_items[$index];
        $remark = $remarks[$index];

        $stmt->bind_param("isss", $appointment_id, $test_item, $remark, $result_date);
        $stmt->execute();

        $logData .= "Test: $test_item | Remarks: $remark\n";
        $logData .= "------------------------------------------------------\n";
    }

    file_put_contents($logFile, $logData, FILE_APPEND);

    $stmt->close();
    $conn->close();

    $_SESSION["message"] = "Test results saved successfully!";
    header("Location: ../payment.php?appointment_id=" . $appointment_id);
    exit();
}
?>
