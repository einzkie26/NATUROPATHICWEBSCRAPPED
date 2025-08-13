<div class="modal fade" id="editPatientModal" tabindex="-1" aria-labelledby="editPatientModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content bg-dark text-white">
            <div class="modal-header">
                <h5 class="modal-title" id="editPatientModalLabel">Edit Patient</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editPatientForm" action="handlers/update_patient.php" method="POST">
                    <input type="hidden" name="patient_id" id="edit_patient_id">

                    <div class="mb-3">
                        <label for="edit_name" class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" id="edit_name" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_age" class="form-label">Age</label>
                        <input type="number" name="age" class="form-control" id="edit_age" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_birth_date" class="form-label">Birth Date</label>
                        <input type="date" name="birth_date" class="form-control" id="edit_birth_date" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_streetaddress" class="form-label">Street Address</label>
                        <input type="text" name="streetaddress" class="form-control" id="edit_streetaddress" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_barangay" class="form-label">Barangay</label>
                        <input type="text" name="barangay" class="form-control" id="edit_barangay" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_city" class="form-label">City</label>
                        <input type="text" name="city" class="form-control" id="edit_city" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_contact_no" class="form-label">Contact No.</label>
                        <input type="text" name="contact_no" class="form-control" id="edit_contact_no" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_gender" class="form-label">Gender</label>
                        <select class="form-select" name="gender" id="edit_gender" required>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="edit_health_complaints" class="form-label">Health Complaints</label>
                        <textarea name="health_complaints" class="form-control" id="edit_health_complaints"></textarea>
                    </div>

                    <button type="submit" class="btn btn-success w-100">Save Changes</button>
                </form>
            </div>
        </div>
    </div>
</div>