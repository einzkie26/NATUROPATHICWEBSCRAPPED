<div class="modal fade" id="historyModal" tabindex="-1" aria-labelledby="historyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content bg-dark text-white">
            <div class="modal-header">
                <h5 class="modal-title" id="historyModalLabel">Prescription History</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table class="table table-dark table-striped">
                    <thead>
                        <tr>
                            <th>Patient Name</th>
                            <th>Medicine</th>
                            <th>Dosage</th>
                            <th>Date Prescribed</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        include 'database/db.php';

                        $query = "SELECT f.name AS patient_name, pm.medicine_name, pm.dosage, pm.date_prescribed, pm.appointment_id
                                FROM prescribed_medicine pm
                                JOIN appointments a ON pm.appointment_id = a.appointment_id
                                JOIN fill f ON a.patient_id = f.patient_id
                                ORDER BY pm.date_prescribed DESC";

                        $result = $conn->query($query);

                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>
                                        <td>{$row['patient_name']}</td>
                                        <td>{$row['medicine_name']}</td>
                                        <td>{$row['dosage']}</td>
                                        <td>{$row['date_prescribed']}</td>
                                        <td>
                                            <a href='receipts/prescription_{$row['appointment_id']}.txt' class='btn btn-sm btn-primary' download>Download</a>
                                        </td>
                                      </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5' class='text-center'>No prescriptions found.</td></tr>";
                        }

                        $conn->close();
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>