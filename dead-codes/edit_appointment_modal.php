<div class="modal fade" id="editAppointmentModal" tabindex="-1" aria-labelledby="editAppointmentModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content bg-dark text-white">
            <div class="modal-header">
                <h5 class="modal-title">Edit Appointment</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editAppointmentForm" action="handlers/update_appointment.php" method="POST">
                    <input type="hidden" id="edit_appointment_id" name="appointment_id">

                    <div class="mb-3">
                        <label class="form-label">Select Patient</label>
                        <select class="form-control" id="edit_patient_id" name="patient_id" required>
                            <?php
                            include '../database/db.php';
                            $result = $conn->query("SELECT patient_id, name FROM fill");
                            while ($row = $result->fetch_assoc()) {
                                echo "<option value='{$row['patient_id']}'>{$row['name']}</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Select Doctor</label>
                        <select class="form-control" id="edit_doctor_id" name="doctor_id" required>
                            <?php
                            $result = $conn->query("SELECT user_id, fullname FROM users WHERE role = 'doctor'");
                            while ($row = $result->fetch_assoc()) {
                                echo "<option value='{$row['user_id']}'>{$row['fullname']}</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Appointment Date</label>
                        <input type="date" class="form-control" id="edit_appointment_date" name="appointment_date" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Appointment Time</label>
                        <input type="time" class="form-control" id="edit_appointment_time" name="appointment_time" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-control" id="edit_status" name="status" required>
                            <option value="Pending">Pending</option>
                            <option value="Completed">Completed</option>
                            <option value="Cancelled">Cancelled</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-success w-100">Update Appointment</button>
                </form>
            </div>
        </div>
    </div>
</div>
