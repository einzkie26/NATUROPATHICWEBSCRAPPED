<?php
session_start();
include '../database/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstname = trim($_POST["firstname"]);
    $middlename = trim($_POST["middlename"]) ?? null;
    $lastname = trim($_POST["lastname"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirmPassword = $_POST["confirmPassword"];
    $role = $_POST["role"] ?? 'Staff';

    if (!preg_match("/^[a-zA-Z\s]+$/", $firstname) || 
        (!empty($middlename) && !preg_match("/^[a-zA-Z\s]+$/", $middlename)) || 
        !preg_match("/^[a-zA-Z\s]+$/", $lastname)) {
        $_SESSION["error"] = "Names must contain only letters and spaces.";
        $_SESSION["show_modal"] = "signUpModal";
        header("Location: ../index.php#signUpModal");
        exit;
    }

    $_SESSION["form_data"] = [
        "firstname" => $firstname,
        "middlename" => $middlename,
        "lastname" => $lastname,
        "email" => $email,
        "role" => $role
    ];

    if ($password !== $confirmPassword) {
        $_SESSION["error"] = "Passwords do not match!";
        $_SESSION["show_modal"] = "signUpModal";
        header("Location: ../index.php#signUpModal");
        exit();
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("CALL RegisterUser(?, ?, ?, ?, ?, ?, @result)");
    $stmt->bind_param("ssssss", $firstname, $middlename, $lastname, $email, $hashedPassword, $role);
    $stmt->execute();
    $stmt->close();

    $resultQuery = $conn->query("SELECT @result AS result");
    $row = $resultQuery->fetch_assoc();
    $result = $row['result'];

    if ($result === "Success") {
        $_SESSION["success"] = "Registration successful!";
        header("Location: ../index.php");
    } else {
        $_SESSION["error"] = $result;
        $_SESSION["show_modal"] = "signUpModal";
        header("Location: ../index.php#signUpModal");
    }

    $conn->close();
    exit();
}
?>
