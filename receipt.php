<?php
include './database/db.php';

if (!isset($_GET['receipt_no'])) {
    die("Invalid request");
}

$receipt_no = $_GET['receipt_no'];
$stmt = $conn->prepare("
    SELECT t.transaction_id, t.amount, t.payment_method, t.receipt_no, t.transaction_date, f.name 
    FROM transactions t
    INNER JOIN Appointments a ON t.appointment_id = a.appointment_id
    INNER JOIN fill f ON a.patient_id = f.patient_id
    WHERE t.receipt_no = ?
");
$stmt->bind_param("s", $receipt_no);
$stmt->execute();
$result = $stmt->get_result();
$transaction = $result->fetch_assoc();
$stmt->close();
$conn->close();

if (!$transaction) {
    die("No transaction found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Receipt</title>
    <link rel="stylesheet" href="./css/bootstrap.min.css">
</head>
<body class="bg-light text-dark p-5">
<?php include './assets/navbar_receipt.php'; ?>
    <div class="container bg-white p-4 rounded shadow-sm">
        <h2 class="text-center">Payment Receipt</h2>
        <hr>
        <p><strong>Receipt No:</strong> <?= htmlspecialchars($transaction['receipt_no']) ?></p>
        <p><strong>Patient:</strong> <?= htmlspecialchars($transaction['name']) ?></p>
        <p><strong>Amount Paid:</strong> PHP <?= number_format($transaction['amount'], 2) ?></p>
        <p><strong>Payment Method:</strong> <?= htmlspecialchars($transaction['payment_method']) ?></p>
        <p><strong>Date:</strong> <?= $transaction['transaction_date'] ?></p>
        <hr>
        <button onclick="window.print()" class="btn btn-primary w-100">Print Receipt</button>
    </div>
</body>
</html>
