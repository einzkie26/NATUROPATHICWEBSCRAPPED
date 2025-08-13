<div class="modal fade" id="prescribeMedicineModal" tabindex="-1" aria-labelledby="prescribeMedicineModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content bg-dark text-white">
            <div class="modal-header">
                <h5 class="modal-title" id="prescribeMedicineModalLabel">Prescribe Medicine</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="./handlers/prescribemed_handler.php" method="POST">
                    <input type="hidden" id="appointment_id" name="appointment_id">
                    <input type="hidden" id="prescribed_by" name="prescribed_by" value="<?php echo $_SESSION['user_id']; ?>">

                    <div class="mb-3">
                        <label for="patient_name" class="form-label">Patient Name</label>
                        <input type="text" id="patient_name" class="form-control" readonly>
                    </div>

                    <div class="mb-3">
                        <label for="medicine_name" class="form-label">Medicine Name</label>
                        <textarea class="form-control" id="medicine_name" name="medicine_name" rows="3" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="dosage" class="form-label">Dosage</label>
                        <input type="text" class="form-control" id="dosage" name="dosage" required>
                    </div>

                    <div class="mb-3">
                        <label for="quantity" class="form-label">Quantity</label>
                        <input type="number" class="form-control" id="quantity" name="quantity" min="1" required>
                    </div>

                    <div class="mb-3">
                        <label for="instructions" class="form-label">Instructions</label>
                        <textarea class="form-control" id="instructions" name="instructions" rows="3" required></textarea>
                    </div>

                    <input type="hidden" id="date_prescribed" name="date_prescribed" value="<?php echo date('Y-m-d'); ?>">

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">Save Prescription</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
