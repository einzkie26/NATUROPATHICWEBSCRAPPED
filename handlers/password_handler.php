<?php
session_start();
include '../database/db.php';

if (!isset($_SESSION["user_id"])) {
    $_SESSION["error"] = "Unauthorized access!";
    header("Location: ../index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["current_password"], $_POST["new_password"], $_POST["confirm_password"])) {
    $user_id = $_SESSION["user_id"];
    $current_password = trim($_POST["current_password"]);
    $new_password = $_POST["new_password"];
    $confirm_password = $_POST["confirm_password"];

    if ($new_password !== $confirm_password) {
        $_SESSION["error"] = "New passwords do not match!";
        header("Location: ../index.php#userPreferencesModal");
        exit();
    }

    $stmt = $conn->prepare("SELECT password FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($hashed_password);
    $stmt->fetch();
    $stmt->close();

    if (!password_verify($current_password, $hashed_password)) {
        $_SESSION["error"] = "Incorrect current password!";
        header("Location: ../index.php#userPreferencesModal");
        exit();
    }

    $new_hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("UPDATE users SET password = ? WHERE user_id = ?");
    $stmt->bind_param("si", $new_hashed_password, $user_id);

    if ($stmt->execute()) {
        $_SESSION["success"] = "Password updated successfully!";
        $_SESSION["password_updated"] = true;
        header("Location: ../index.php#userPreferencesModal");
        exit();
    } else {
        $_SESSION["error"] = "Error updating password!";
    }

    $stmt->close();
    $conn->close();
    header("Location: ../index.php#userPreferencesModal");
    exit();
}
?>
