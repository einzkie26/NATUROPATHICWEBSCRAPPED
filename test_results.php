<?php
session_start();
include './database/db.php';
include './log_action.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: log_in.php");
    exit();
}

$appointment_id = $_GET['appointment_id'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Results</title>
    <link rel="stylesheet" href="./css/bootstrap.min.css">
</head>
<body class="bg-dark text-white">

<?php include './assets/navbar_nosidebar.php'; ?>
<?php include './assets/alert.php'; ?>

<div class="container mt-5">
    <h2 class="text-center">Test Results for Appointment #<?= htmlspecialchars($appointment_id) ?></h2>
    <?php
    $stmt = $conn->prepare("SELECT test_item, remarks FROM test_results WHERE appointment_id = ?");
    $stmt->bind_param("i", $appointment_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0): ?>
        <h4 class="mt-4">Previously Saved Test Results</h4>
        <table class="table table-bordered table-dark">
            <thead>
                <tr>
                    <th>Test Name</th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['test_item']) ?></td>
                        <td><?= htmlspecialchars($row['remarks']) ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="text-warning">No test results found.</p>
    <?php endif;
    $stmt->close();
    ?>
    <form action="handlers/save_test_handler.php" method="POST">
        <input type="hidden" name="appointment_id" value="<?= htmlspecialchars($appointment_id) ?>">

        <?php
        $tests = [
            "Cardiovascular Analysis",
            "Cerebrovascular Analysis",
            "Gastrointestinal Function Analysis",
            "Large Intestine Function",
            "Liver Function Analysis",
            "Gallbladder Function Analysis (Gallstone, Polyp & Inflammation)",
            "Kidney Function Analysis",
            "Lung Function Analysis"
        ];
        $remarks = ["Normal", "Mild (Low)", "Mild (High)", "Moderate (Low)", "Moderate (High)", "Severe (Low)", "Severe (High)"];
        ?>

        <h4 class="mt-4">Select Additional Tests</h4>
        <div class="mb-3">
            <?php foreach ($tests as $index => $test): ?>
                <div class="border p-3 mb-2 rounded">
                    <input type="checkbox" name="selected_tests[]" value="<?= $index ?>" id="test_<?= $index ?>" class="form-check-input" onchange="toggleRemarks(<?= $index ?>)">
                    <label for="test_<?= $index ?>" class="ms-2"><?= $test ?></label>
                    <input type="hidden" name="test_items[<?= $index ?>]" value="<?= $test ?>">

                    <div id="remarks_<?= $index ?>" class="mt-2" style="display: none;">
                        <label>Remarks:</label>
                        <select name="remarks[<?= $index ?>]" class="form-select bg-dark text-white">
                            <?php foreach ($remarks as $remark): ?>
                                <option value="<?= $remark ?>"><?= $remark ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <button type="submit" class="btn btn-success w-100">Save Test Results</button>
    </form>
</div>

<script>
function toggleRemarks(index) {
    var checkbox = document.getElementById("test_" + index);
    var remarksDiv = document.getElementById("remarks_" + index);
    
    if (checkbox.checked) {
        remarksDiv.style.display = "block";
    } else {
        remarksDiv.style.display = "none";
    }
}
</script>
</body>
</html>
