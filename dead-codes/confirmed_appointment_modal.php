<div class="modal fade" id="confirmedAppointmentsModal" tabindex="-1" aria-labelledby="confirmedAppointmentsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content bg-dark text-white">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmedAppointmentsModalLabel">Confirmed Appointments</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered table-striped text-white">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Patient</th>
                            <th>Doctor</th>
                            <th>Appointment Date</th>
                            <th>Appointment Time</th>
                            <th>Confirmed At</th>
                            <th>Actions</th>    
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        include './database/db.php';

                        $query = "SELECT a.appointment_id, f.name AS patient_name, u.fullname AS doctor_name, 
                                a.appointment_date, a.appointment_time, a.confirmed_at
                                FROM appointments a
                                JOIN fill f ON a.patient_id = f.patient_id
                                JOIN users u ON a.doctor_id = u.user_id
                                WHERE a.status = 'Confirmed'";

                        $result = $conn->query($query);

                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>
                                    <td>{$row['appointment_id']}</td>
                                    <td>{$row['patient_name']}</td>
                                    <td>{$row['doctor_name']}</td>
                                    <td>{$row['appointment_date']}</td>
                                    <td>" . date("h:i A", strtotime($row['appointment_time'])) . "</td>
                                    <td>" . ($row['confirmed_at'] ? date("Y-m-d h:i A", strtotime($row['confirmed_at'])) : "N/A") . "</td>
                                    <td>
                                        <button class='btn btn-primary btn-sm' onclick='prescribeMedicine({$row['appointment_id']}, \"{$row['patient_name']}\")'>Prescribe Medicine</button>
                                        </td>
                                    </td>
                                </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='7' class='text-center'>No completed appointments</td></tr>";
                        }

                        $conn->close();
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
