<?php
session_start();
include '../database/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["patient_id"];
    $name = $_POST["name"];
    $age = $_POST["age"];
    $birth_date = $_POST["birth_date"];
    $street_address = $_POST["street_address"];
    $barangay = isset($_POST["barangay"]) ? $_POST["barangay"] : null;
    $city = isset($_POST["city"]) ? $_POST["city"] : null;
    $zip_code = isset($_POST["zip_code"]) ? $_POST["zip_code"] : null;
    $contact_no = $_POST["contact_no"];
    $gender = $_POST["gender"];
    $health_complaints = $_POST["health_complaints"];

    $stmt = $conn->prepare("UPDATE fill SET name=?, age=?, birth_date=?, street_address=?, barangay=?, city=?, zip_code=?, contact_no=?, gender=?, health_complaints=? WHERE patient_id=?");
    $stmt->bind_param("sissssssssi", $name, $age, $birth_date, $street_address, $barangay, $city, $zip_code, $contact_no, $gender, $health_complaints, $id);

    if ($stmt->execute()) {
        $_SESSION["success"] = "Patient details updated successfully!";
        header("Location: ../list_users_patients.php");
        exit();
    } else {
        $_SESSION["error"] = "Error updating patient: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
    header("Location: ../index.php");
    exit();
}
?>
