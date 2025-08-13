<?php
session_start();
include './database/db.php';
date_default_timezone_set('Asia/Manila');

if (!isset($_SESSION['user_id'])) {
    header("Location: log_in.php");
    exit();
}

$patientQuery = "SELECT COUNT(*) AS total_patients FROM fill";
$patientResult = $conn->query($patientQuery);
$patientCount = $patientResult->fetch_assoc()['total_patients'];

$userQuery = "SELECT COUNT(*) AS total_users FROM users";
$userResult = $conn->query($userQuery);
$userCount = $userResult->fetch_assoc()['total_users'];

$appointmentCountsQuery = "SELECT 
    SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) AS pending_count,
    SUM(CASE WHEN status = 'Confirmed' THEN 1 ELSE 0 END) AS confirmed_count,
    SUM(CASE WHEN status = 'Cancelled' THEN 1 ELSE 0 END) AS cancelled_count
    FROM appointments";

$appointmentCountsResult = $conn->query($appointmentCountsQuery);
$appointmentCounts = $appointmentCountsResult->fetch_assoc();

$query = "SELECT pm.medicine_name, SUM(pm.quantity) AS total_quantity, pm.date_prescribed, u.firstname, u.lastname 
          FROM prescribed_medicine pm
          JOIN users u ON pm.prescribed_by = u.user_id
          GROUP BY pm.medicine_name, pm.date_prescribed, pm.prescribed_by";
$result = $conn->query($query);

$medicines = [];
$quantities = [];
$labels = [];

while ($row = $result->fetch_assoc()) {
    $medicines[] = $row['medicine_name'];
    $quantities[] = $row['total_quantity'];
    $labels[] = $row['medicine_name'] . " (" . $row['total_quantity'] . " qty) - " . $row['firstname'] . " " . $row['lastname'] . " [" . $row['date_prescribed'] . "]";
}

$pendingCount = $appointmentCounts['pending_count'];
$confirmedCount = $appointmentCounts['confirmed_count'];
$cancelledCount = $appointmentCounts['cancelled_count'];

$patients = $conn->query("SELECT patient_id, name, created_at FROM fill ORDER BY created_at DESC");
$users = $conn->query("SELECT user_id, firstname, middlename, lastname, role, created_at FROM users ORDER BY created_at DESC");

$query = "SELECT pm.prescription_id, a.appointment_id, f.name AS patient_name, 
                 pm.medicine_name, pm.dosage, pm.quantity, pm.instructions, 
                 u.firstname, u.lastname, pm.date_prescribed
          FROM prescribed_medicine pm
          JOIN appointments a ON pm.appointment_id = a.appointment_id
          JOIN fill f ON a.patient_id = f.patient_id
          JOIN users u ON pm.prescribed_by = u.user_id
          ORDER BY pm.date_prescribed DESC";
$prescriptions = $conn->query($query);

$query = "SELECT medicine_name, SUM(quantity) as total_quantity FROM prescribed_medicine GROUP BY medicine_name";
$result = $conn->query($query);

$medicines = [];
$quantities = [];
while ($row = $result->fetch_assoc()) {
    $medicines[] = $row['medicine_name'];
    $quantities[] = $row['total_quantity'];
}

$testResultsQuery = "SELECT tr.test_item, a.appointment_date, a.appointment_id 
                     FROM test_results tr
                     JOIN appointments a ON tr.appointment_id = a.appointment_id
                     ORDER BY a.appointment_date ASC";
$testResults = $conn->query($testResultsQuery);

$ganttData = [];
while ($row = $testResults->fetch_assoc()) {
    $ganttData[] = [
        "test_item" => $row['test_item'],
        "appointment_date" => $row['appointment_date']
    ];
}

$ganttDataJson = json_encode($ganttData);

$medicines_json = json_encode($medicines);
$quantities_json = json_encode($quantities);
$labels_json = json_encode($labels);

$total_stmt = $conn->prepare("SELECT SUM(amount) AS total_earnings FROM transactions");
$total_stmt->execute();
$total_result = $total_stmt->get_result();
$total_earnings = $total_result->fetch_assoc()['total_earnings'];
$total_stmt->close();

// Fetch patient data
$patients_stmt = $conn->prepare("
    SELECT DISTINCT p.name, t.amount, t.transaction_date, t.receipt_no, tr.test_item
    FROM transactions t
    INNER JOIN appointments a ON t.appointment_id = a.appointment_id
    INNER JOIN fill p ON a.patient_id = p.patient_id
    INNER JOIN test_results tr ON a.appointment_id = tr.appointment_id
");
$patients_stmt->execute();
$patients_result = $patients_stmt->get_result();
$patients_stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports</title>
    <link href="./css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
</head>
<body class="bg-dark text-white">

<?php include './assets/navbar_nosidebar.php'; ?>
<?php include './assets/scripts.php'; ?>

<div class="container mt-4">
    <a href="index.php" class="btn btn-outline-light">Back to Home</a>
    <h2 class="text-center mb-4" data-aos="fade-up">System Reports</h2>
    
    <div class="row">
        <div class="col-md-4">
            <div class="card bg-success text-white" data-aos="fade-right">
                <div class="card-body">
                    <h5>Total Patients</h5>
                    <h3><?php echo $patientCount; ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-info text-white" data-aos="fade-up">
                <div class="card-body">
                    <h5>Total Users</h5>
                    <h3><?php echo $userCount; ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-warning text-dark" data-aos="fade-left">
                <div class="card-body">
                    <h5>Total Appointments</h5>
                    <h3><?php echo ($pendingCount + $confirmedCount + $cancelledCount); ?></h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-md-4">
            <div class="card bg-primary text-white" data-aos="fade-right">
                <div class="card-body">
                    <h5>Pending Appointments</h5>
                    <h3><?php echo $pendingCount; ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white" data-aos="fade-up">
                <div class="card-body">
                    <h5>Confirmed Appointments</h5>
                    <h3><?php echo $confirmedCount; ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-danger text-white" data-aos="fade-left">
                <div class="card-body">
                    <h5>Cancelled Appointments</h5>
                    <h3><?php echo $cancelledCount; ?></h3>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4" data-aos="fade" data-aos-delay="500">
        <h4>Registered Patients</h4>
        <table class="table table-bordered table-dark">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Registered Date</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $patients->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['patient_id']; ?></td>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo date("Y-m-d h:i A", strtotime($row['created_at'])); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-4" data-aos="fade" data-aos-delay="500">
        <h4>Registered Users</h4>
        <table class="table table-bordered table-dark">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Full Name</th>
                    <th>Role</th>
                    <th>Registered Date</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $users->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['user_id']; ?></td>
                        <td><?php echo $row['firstname'] . ' ' . $row['middlename'] . ' ' . $row['lastname']; ?></td>
                        <td><?php echo ucfirst($row['role']); ?></td>
                        <td><?php echo date("Y-m-d h:i A", strtotime($row['created_at'])); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <div class="container mt-4" data-aos="fade-up" data-aos-delay="500">
    <h2 class="text-center mb-4">Prescription Reports</h2>
    <table class="table table-bordered table-dark">
        <thead>
            <tr>
                <th>#</th>
                <th>Patient</th>
                <th>Medicine</th>
                <th>Dosage</th>
                <th>Quantity</th>
                <th>Instructions</th>
                <th>Prescribed By</th>
                <th>Date Prescribed</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $prescriptions->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['prescription_id']; ?></td>
                    <td><?php echo $row['patient_name']; ?></td>
                    <td><?php echo $row['medicine_name']; ?></td>
                    <td><?php echo $row['dosage']; ?></td>
                    <td><?php echo $row['quantity']; ?></td>
                    <td><?php echo $row['instructions']; ?></td>
                    <td><?php echo $row['firstname'] . ' ' . $row['lastname']; ?></td>
                    <td><?php echo date("Y-m-d", strtotime($row['date_prescribed'])); ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-center" data-aos="fade-up" data-aos-delay="300">
    <div class="mt-4 w-75 p-5 text-center">
        <h4>Prescription Summary</h4>
        <canvas id="prescriptionChart"></canvas>
    </div>
</div>

<div class="container mt-5">
    <h2 class="text-center mb-4">Test Result Reports</h2>
    
    <div class="text-center mb-4">
        <h5 class="fw-bold">Total Earnings:</h5>
        <p class="fs-4 text-success fw-bold bg-success text-white p-2 border-4">PHP <?php echo number_format($total_earnings, 2); ?></p>
    </div>

    <h3 class="mb-3">Patients with Test Results</h3>

    <div class="table-responsive">
        <table class="table table-dark table-bordered text-center">
            <thead class="table-light text-dark">
                <tr>
                    <th>Patient Name</th>
                    <th>Receipt Number</th>
                    <th>Amount Paid</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $patients_result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo isset($row['receipt_no']) ? htmlspecialchars($row['receipt_no']) : '<span class="text-danger">N/A</span>'; ?></td>
                        <td class="fw-bold text-success">PHP <?php echo number_format($row['amount'], 2); ?></td>
                        <td><?php echo htmlspecialchars($row['transaction_date']); ?></td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <?php if (!empty($row['receipt_no'])): ?>
                                    <a href="./receipt.php?receipt_no=<?php echo urlencode($row['receipt_no']); ?>" 
                                       class="btn btn-primary btn-sm" target="_blank">
                                        Print
                                    </a>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark">No Receipt</span>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-chart-3d"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const ctx = document.getElementById("prescriptionChart").getContext("2d");
        const medicineLabels = <?php echo $labels_json; ?>;
        const medicineQuantities = <?php echo $quantities_json; ?>;
        
        new Chart(ctx, {
            type: "doughnut",
            data: {
                labels: medicineLabels,
                datasets: [{
                    data: medicineQuantities,
                    backgroundColor: ["#ff6384", "#36a2eb", "#ffce56", "#4bc0c0", "#9966ff", "#ff9f40"],
                    borderColor: "#ffffff",
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: "top",
                        labels: {
                            color: "#ffffff",
                            font: { size: 14 }
                        }
                    },
                    title: {
                        display: true,
                        color: "#ffffff",
                        font: { size: 18 }
                    },
                    tooltip: {
                        callbacks: {
                            label: function (tooltipItem) {
                                return medicineLabels[tooltipItem.dataIndex];
                            }
                        }
                    }
                },
                cutout: "30%",
                rotation: -0.5 * Math.PI,
                animation: {
                    animateRotate: true,
                    animateScale: true
                }
            }
        });
    });
</script>
</body>
</html>
