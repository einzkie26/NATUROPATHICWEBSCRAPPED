<div class="modal fade" id="appointmentModal" tabindex="-1" aria-labelledby="appointmentModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content bg-dark text-white">
            <div class="modal-header">
                <h5 class="modal-title" id="appointmentModalLabel">Schedule an Appointment</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="appointmentForm" action="handlers/appointment_handler.php" method="POST">
                    
                    <div class="mb-3">
                        <label class="form-label">Select Patient</label>
                        <select class="form-control" id="patient_id" name="patient_id" required>
                            <option value="">-- Select Patient --</option>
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
                        <select class="form-control" id="doctor_id" name="doctor_id" required>
                            <option value="">-- Select Doctor --</option>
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
                        <input type="date" class="form-control" id="appointment_date" name="appointment_date" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Appointment Time</label>
                        <input type="time" class="form-control" id="appointment_time" name="appointment_time" required>
                    </div>

                    <button type="submit" class="btn btn-success w-100">Book Appointment</button>
                </form>
                <hr>
                <button type="button" class="btn btn-info w-100 mt-2" 
                    data-bs-dismiss="modal" 
                    onclick="setTimeout(() => { new bootstrap.Modal(document.getElementById('savedAppointmentsModal')).show(); }, 500);">
                    View Saved Appointments
                </button>
            </div>
        </div>
    </div>
</div>
