<?php
include '../database/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['test_id'])) {
    $test_id = $_POST['test_id'];

    $stmt = $conn->prepare("DELETE FROM test_results WHERE test_id = ?");
    $stmt->bind_param("i", $test_id);

    if ($stmt->execute()) {
        $_SESSION["success"] = "Test result deleted successfully";
        header("Location: ../reports.php?success=Test result deleted successfully");
        exit();
    } else {
        header("Location: ../reports.php?error=Failed to delete test result");
        exit();
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: reports.php");
    exit();
}
?>
