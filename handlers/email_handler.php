<?php
session_start();
include '../database/db.php';

// Ensure the user is logged in
if (!isset($_SESSION["user_id"])) {
    $_SESSION["error"] = "Unauthorized access!";
    header("Location: ../index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["new_email"])) {
    $user_id = $_SESSION["user_id"];
    $new_email = trim($_POST["new_email"]);

    // Validate email format
    if (!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION["error"] = "Invalid email format!";
        header("Location: ../index.php#userPreferencesModal");
        exit();
    }

    // Check if email is already taken
    $stmt = $conn->prepare("SELECT email FROM users WHERE email = ? AND user_id != ?");
    $stmt->bind_param("si", $new_email, $user_id);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $_SESSION["error"] = "Email is already registered!";
        header("Location: ../index.php#userPreferencesModal");
        exit();
    }
    $stmt->close();

    // Update email
    $stmt = $conn->prepare("UPDATE users SET email = ? WHERE user_id = ?");
    $stmt->bind_param("si", $new_email, $user_id);

    if ($stmt->execute()) {
        $_SESSION["email"] = $new_email;
        $_SESSION["success"] = "Email updated successfully! to " . $new_email;
        header("Location: ../index.php#userPreferencesModal");
        exit();
    } else {
        $_SESSION["error"] = "Error updating email!";
    }

    $stmt->close();
    $conn->close();
    header("Location: ../index.php#userPreferencesModal");
    exit();
}
?>
