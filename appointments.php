<?php
session_start();
include './database/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: log_in.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schedule an Appointment</title>
    <link rel="stylesheet" href="./css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
</head>
<body class="bg-dark text-white">

<?php include './assets/navbar_nosidebar.php'; ?>
<?php include './assets/alert.php'; ?>
<?php include './assets/scripts.php'; ?>

<div class="container mt-5 mb-4">
    <a href="index.php" class="btn btn-outline-light">Back to Home</a>
</div>

<div class="container mt-5" data-aos="fade" data-aos-delay="300">
    <h2 class="text-center" data-aos="fade-up">Schedule an Appointment</h2>
    <div class="card bg-dark text-white p-4">
        <form action="handlers/appointment_handler.php" method="POST">
            <div class="mb-3">
                <label class="form-label">Select Patient</label>
                <select class="form-control" data-aos="fade" data-aos-delay="500" id="patient_id" name="patient_id" required>
                    <option value="">-- Select Patient --</option>
                    <?php
                    $result = $conn->query("SELECT patient_id, name FROM fill");
                    while ($row = $result->fetch_assoc()) {
                        echo "<option value='{$row['patient_id']}'>{$row['name']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Select Doctor</label>
                <select class="form-control" data-aos="fade" data-aos-delay="700" id="doctor_id" name="doctor_id" required>
                    <option value="">-- Select Doctor --</option>
                    <?php
                    $result = $conn->query("SELECT user_id, CONCAT(firstname, ' ', lastname) AS fullname FROM users WHERE role = 'Doctor'");
                    while ($row = $result->fetch_assoc()) {
                        echo "<option value='{$row['user_id']}'>{$row['fullname']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Appointment Date</label>
                <input type="date" class="form-control" data-aos="fade" data-aos-delay="900" id="appointment_date" name="appointment_date" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Appointment Time</label>
                <input type="time" class="form-control" data-aos="fade" data-aos-delay="1000" id="appointment_time" name="appointment_time" required>
            </div>

            <input type="hidden" name="status" value="Pending">
            <button type="submit" class="btn btn-success w-100" data-aos="fade-down" data-aos-delay="1100">Book Appointment</button>
        </form>
    </div>
</div>

<div class="container mt-5 pt-5">
    <form method="GET" action="" class="mb-1" data-aos="fade" data-aos-delay="1300">
        <label for="status" class="form-label">Filter by Status:</label>
        <select name="status" class="form-select w-25 bg-dark text-white" onchange="this.form.submit()">
            <option value="">All</option>
            <option value="Pending" <?= isset($_GET['status']) && $_GET['status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
            <option value="Confirmed" <?= isset($_GET['status']) && $_GET['status'] == 'Confirmed' ? 'selected' : '' ?>>Confirmed</option>
            <option value="Cancelled" <?= isset($_GET['status']) && $_GET['status'] == 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
        </select>
    </form>

    <table class="table table-dark table-hover" data-aos="fade" data-aos-delay="200">
        <thead>
            <tr>
                <th>#</th>
                <th>Patient Name</th>
                <th>Doctor Name</th>
                <th>Date</th>
                <th>Time Confirmed</th>
                <th>Appointment Time</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $statusFilter = isset($_GET['status']) && !empty($_GET['status']) ? $_GET['status'] : null;

            $query = "SELECT a.appointment_id, f.name AS patient_name, u.firstname AS doctor_name, 
                 a.appointment_date, a.appointment_time, a.status, a.confirmed_at
          FROM appointments a
          JOIN fill f ON a.patient_id = f.patient_id
          JOIN users u ON a.doctor_id = u.user_id";

            if ($statusFilter) {
                $query .= " WHERE a.status = ?";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("s", $statusFilter);
            } else {
                $stmt = $conn->prepare($query);
            }

            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $i = 1;
                while ($row = $result->fetch_assoc()) {
                    ?>
                    <tr>
                        <td><?= $i ?></td>
                        <td><?= htmlspecialchars($row['patient_name']) ?></td>
                        <td><?= htmlspecialchars($row['doctor_name']) ?></td>
                        <td><?= htmlspecialchars($row['appointment_date']) ?></td>
                        <td><?= $row['status'] === 'Confirmed' ? htmlspecialchars($row['confirmed_at']) : '-' ?></td>
                        <td><?= htmlspecialchars($row['appointment_time']) ?></td>
                        <td>
                            <span class="badge bg-<?= ($row['status'] == 'Confirmed') ? 'success' : (($row['status'] == 'Pending') ? 'warning' : 'danger') ?>">
                                <?= htmlspecialchars($row['status']) ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($row['status'] == 'Confirmed') : ?>
                                <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#detailsModal<?= $row['appointment_id'] ?>">
                                    View Details
                                </button>
                                <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal<?= $row['appointment_id'] ?>">
                                Cancel
                            </button>
                            <?php else : ?>
                                <a href="handlers/update_appointment_handler.php?id=<?= $row['appointment_id'] ?>&status=Confirmed" class="btn btn-success btn-sm">Confirm</a>
                                <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal<?= $row['appointment_id'] ?>">
                                Cancel
                            </button>
                            <?php endif; ?>
                        </td>
                    </tr>

                    <div class="modal fade" id="detailsModal<?= $row['appointment_id'] ?>" tabindex="-1" aria-labelledby="detailsModalLabel<?= $row['appointment_id'] ?>" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark text-white">
            <div class="modal-header">
                <h5 class="modal-title">Appointment Details - <?= htmlspecialchars($row['patient_name']) ?></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <h6>Patient: <strong><?= htmlspecialchars($row['patient_name']) ?></strong></h6>
                <p>Doctor: <strong><?= htmlspecialchars($row['doctor_name']) ?></strong></p>
                <p>Date: <strong><?= htmlspecialchars($row['appointment_date']) ?></strong></p>
                <p>Time: <strong><?= htmlspecialchars($row['appointment_time']) ?></strong></p>
                <?php if ($row['status'] == 'Confirmed') : ?>
                <p>Confirmed At: <strong><?= htmlspecialchars($row['confirmed_at']) ?></strong></p>
            <?php endif; ?>

                <h6 class="mt-3">Choose an option:</h6>
                <div class="d-flex justify-content-around mt-3">
                    <a href="prescribed_medicines.php?appointment_id=<?= $row['appointment_id'] ?>" class="btn btn-outline-info">Prescribed Medicines</a>
                    <a href="test_results.php?appointment_id=<?= $row['appointment_id'] ?>" class="btn btn-outline-warning">Test Results</a>
                </div>
            </div>
        </div>
    </div>
</div>

                <div class="modal fade" id="deleteModal<?= $row['appointment_id'] ?>" tabindex="-1" aria-labelledby="deleteModalLabel<?= $row['appointment_id'] ?>" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark text-white">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Cancellation</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <p>Are you sure you want to cancel the appointment for <strong><?= htmlspecialchars($row['patient_name']) ?></strong>?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                <a href="handlers/delete_appointment_handler.php?id=<?= $row['appointment_id'] ?>" class="btn btn-danger">Yes, Cancel</a>
            </div>
        </div>
    </div>
</div>


                    <?php
                    $i++;
                }
            } else {
                echo "<tr><td colspan='7' class='text-center'>No appointments found, create an appointment first</td></tr>";
            }

            $stmt->close();
            ?>
        </tbody>
    </table>
</div>

<script src="./js/bootstrap.bundle.min.js"></script>
</body>
</html>
