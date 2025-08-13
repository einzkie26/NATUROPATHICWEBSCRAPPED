<?php
include '../database/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["patient_id"])) {
    $patient_id = intval($_POST["patient_id"]);

    $deleteQuery = "DELETE FROM fill WHERE patient_id = ?";
    $stmt = $conn->prepare($deleteQuery);
    $stmt->bind_param("i", $patient_id);

    if ($stmt->execute()) {
        echo "success";
    } else {
        echo "Error: " . $conn->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request";
}
?>
