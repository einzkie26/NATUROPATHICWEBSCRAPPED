<?php
session_start();
include './database/db.php';

if (!isset($_GET['appointment_id'])) {
    $_SESSION['error'] = "No appointment selected.";
    header("Location: appointments.php");
    exit();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: log_in.php");
    exit();
}

$appointment_id = $_GET['appointment_id'];
$prescribed_by = $_SESSION['user_id'];

$medicines = [
    "Paracetamol" => "500mg",
    "Amoxicillin" => "250mg",
    "Ibuprofen" => "200mg",
    "Cetirizine" => "10mg",
    "Metformin" => "500mg",
    "Amlodipine" => "5mg",
    "Losartan" => "50mg"
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prescribe Medicine</title>
    <link href="./css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-dark">
    <?php include './assets/navbar_nosidebar.php'; ?>
    <?php include './assets/alert.php'; ?>

<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white text-center">
            <h4>Prescribe Medicine</h4>
        </div>
        <div class="card-body bg-dark text-white">
            <form id="prescriptionForm" action="handlers/save-prescribedmed_handler.php" method="POST">
                <input type="hidden" name="appointment_id" value="<?= $appointment_id; ?>">
                <input type="hidden" name="prescribed_by" value="<?= $prescribed_by; ?>">
                <input type="hidden" id="medicine_data" name="medicine_data">
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Select Medicine:</label>
                    <div id="medicine-list">
                        <?php foreach ($medicines as $name => $dosage): ?>
                            <div class="form-check">
                                <input class="form-check-input medicine-radio" type="radio" name="medicine_name" value="<?= $name; ?>" data-dosage="<?= $dosage; ?>">
                                <label class="form-check-label"> <?= $name; ?> (<?= $dosage; ?>)</label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Dosage:</label>
                        <input type="text" id="dosage" class="form-control" readonly>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Quantity:</label>
                        <input type="number" id="quantity" class="form-control" min="1">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Instructions:</label>
                        <textarea id="instructions" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                
                <div class="d-flex justify-content-between mt-3">
                    <button type="button" id="addMedicine" class="btn btn-success">Add Medicine</button>
                    <button type="submit" id="savePrescription" class="btn btn-primary" disabled>Save Prescription</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm mt-4">
        <div class="card-header bg-primary text-white">
            <h5>Selected Medicines</h5>
        </div>
        <div class="card-body bg-dark text-white">
            <table class="table table-bordered table-dark">
                <thead>
                    <tr>
                        <th>Medicine Name</th>
                        <th>Dosage</th>
                        <th>Quantity</th>
                        <th>Instructions</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="medicineTableBody"></tbody>
            </table>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    let medicineList = [];

    $('.medicine-radio').on('change', function() {
        $('#dosage').val($(this).data('dosage'));
    });

    $('#addMedicine').on('click', function() {
        let medicineName = $('input[name="medicine_name"]:checked').val();
        let dosage = $('#dosage').val();
        let quantity = $('#quantity').val();
        let instructions = $('#instructions').val();

        if (!medicineName || !quantity || !instructions) {
            alert("Please select a medicine and fill all fields.");
            return;
        }

        medicineList.push({ medicine_name: medicineName, dosage: dosage, quantity: quantity, instructions: instructions });
        
        $('#medicineTableBody').append(`
            <tr>
                <td>${medicineName}</td>
                <td>${dosage}</td>
                <td>${quantity}</td>
                <td>${instructions}</td>
                <td><button type="button" class="btn btn-danger btn-sm removeMedicine">Remove</button></td>
            </tr>
        `);

        $('#savePrescription').prop('disabled', false);
        $('input[name="medicine_name"]').prop('checked', false);
        $('#dosage').val('');
        $('#quantity').val('');
        $('#instructions').val('');
    });

    $(document).on('click', '.removeMedicine', function() {
        let rowIndex = $(this).closest('tr').index();
        medicineList.splice(rowIndex, 1);
        $(this).closest('tr').remove();

        if (medicineList.length === 0) {
            $('#savePrescription').prop('disabled', true);
        }
    });

    $('form').on('submit', function() {
        $('#medicine_data').val(JSON.stringify(medicineList));
    });
});
</script>

</body>
</html>
