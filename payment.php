<?php
session_start();
include './database/db.php';
include './log_action.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: log_in.php");
    exit();
}

if (!isset($_GET['appointment_id'])) {
    $_SESSION['error'] = "No appointment selected.";
    header("Location: appointments.php");
    exit();
}

$appointment_id = $_GET['appointment_id'] ?? '';

$test_prices = [
    "Cardiovascular Analysis" => 1000.00,
    "Cerebrovascular Analysis" => 1200.00,
    "Gastrointestinal Function Analysis" => 1500.00,
    "Large Intestine Function" => 1300.00,
    "Liver Function Analysis" => 1100.00,
    "Gallbladder Function Analysis (Gallstone, Polyp & Inflammation)" => 1400.00,
    "Kidney Function Analysis" => 1250.00,
    "Lung Function Analysis" => 1350.00
];

$query = "SELECT test_item FROM test_results WHERE appointment_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $appointment_id);
$stmt->execute();
$result = $stmt->get_result();

$total_amount = 0;
$tests_taken = [];
while ($row = $result->fetch_assoc()) {
    $test_name = $row["test_item"];
    $tests_taken[] = $test_name;
    if (isset($test_prices[$test_name])) {
        $total_amount += $test_prices[$test_name];
    }
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment</title>
    <link rel="stylesheet" href="./css/bootstrap.min.css">
</head>
<body class="bg-dark text-white">
    <?php include './assets/navbar_nosidebar.php'; ?>

<div class="container mt-5">
    <h2 class="text-center">Payment for Appointment #<?= htmlspecialchars($appointment_id) ?></h2>

    <div class="border p-3 mb-3 rounded">
        <h4>Selected Tests:</h4>
        <ul>
            <?php foreach ($tests_taken as $test): ?>
                <li><?= $test ?> - ₱<?= number_format($test_prices[$test] ?? 0, 2) ?></li>
            <?php endforeach; ?>
        </ul>
        <h4>Total Amount: ₱<?= number_format($total_amount, 2) ?></h4>
    </div>

    <form action="handlers/payment_handler.php" method="POST">
        <input type="hidden" name="appointment_id" value="<?= htmlspecialchars($appointment_id) ?>">
        <input type="hidden" name="amount" value="<?= $total_amount ?>">

        <div class="mb-3">
            <label for="payment_method" class="form-label">Payment Method:</label>
            <select name="payment_method" class="form-select bg-dark text-white" required>
                <option value="Cash">Cash</option>
                <option value="Card">Card</option>
                <option value="Insurance">Insurance</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success w-100">Process Payment</button>
    </form>
</div>

</body>
</html>
