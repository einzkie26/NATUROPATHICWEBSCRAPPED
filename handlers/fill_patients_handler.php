<?php
session_start();
include '../database/db.php';

if (!isset($_POST["fullName"], $_POST["age"], $_POST["birthDate"], $_POST["streetAddress"], $_POST["barangay"], $_POST["city"], $_POST["zipCode"], $_POST["contactNo"], $_POST["gender"])) {
    $_SESSION["error"] = "All fields are required!";
    header("Location: ../index.php");
    exit();
}

$fullName = trim($_POST["fullName"]);
$age = intval($_POST["age"]);
$birthDate = $_POST["birthDate"];
$streetAddress = trim($_POST["streetAddress"]);
$barangay = trim($_POST["barangay"]);
$city = trim($_POST["city"]);
$zipCode = trim($_POST["zipCode"]);
$contactNo = trim($_POST["contactNo"]);
$gender = isset($_POST["gender"]) ? trim($_POST["gender"]) : null;
$healthComplaints = isset($_POST["healthComplaints"]) ? implode(", ", $_POST["healthComplaints"]) : "";
$otherHealthComplaint = isset($_POST["otherHealthComplaint"]) ? trim($_POST["otherHealthComplaint"]) : "";

if (!empty($otherHealthComplaint)) {
    $healthComplaints .= (!empty($healthComplaints) ? ", " : "") . $otherHealthComplaint;
}

$checkStmt = $conn->prepare("SELECT COUNT(*) FROM fill WHERE name = ?");
$checkStmt->bind_param("s", $fullName);
$checkStmt->execute();
$checkStmt->bind_result($count);
$checkStmt->fetch();
$checkStmt->close();

if ($count > 0) {
    $_SESSION["error"] = "Patient with the same name already exists!";
    header("Location: ../index.php");
    exit();
}

$stmt = $conn->prepare("CALL FillPatient(?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

$stmt->bind_param("sissssssis", $fullName, $age, $birthDate, $streetAddress, $barangay, $city, $zipCode, $contactNo, $gender, $healthComplaints);

if ($stmt->execute()) {
    $_SESSION["success"] = "Patient added successfully!";
} else {
    $_SESSION["error"] = "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();

header("Location: ../index.php");
exit();
?>
