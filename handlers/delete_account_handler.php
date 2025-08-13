<?php
session_start();
include '../database/db.php';

// Ensure user is logged in
if (!isset($_SESSION["user_id"])) {
    $_SESSION["error"] = "Unauthorized access!";
    header("Location: ../index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["password"])) {
    $user_id = $_SESSION["user_id"];
    $password = trim($_POST["password"]);

    // Fetch current password hash
    $stmt = $conn->prepare("SELECT password FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($hashed_password);
    $stmt->fetch();
    $stmt->close();

    // Verify password
    if (!password_verify($password, $hashed_password)) {
        $_SESSION["error"] = "Incorrect password!";
        $_SESSION["show_PREF_modal"] = "userPreferencesModal";
        header("Location: ../index.php#userPreferencesModal");
        exit();
    }

    // Delete user from database
    $stmt = $conn->prepare("DELETE FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);

    if ($stmt->execute()) {
        session_destroy(); // Log out the user
        header("Location: ../index.php?account_deleted=true");
        exit();
    } else {
        $_SESSION["error"] = "Error deleting account!";
        header("Location: ../index.php#userPreferencesModal");
        exit();
    }
}
?>
