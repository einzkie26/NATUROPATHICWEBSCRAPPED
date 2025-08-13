<div class="modal fade" id="savedAppointmentsModal" tabindex="-1" aria-labelledby="savedAppointmentsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content bg-dark text-white">
            <div class="modal-header">
                <h5 class="modal-title" id="savedAppointmentsModalLabel">Saved Appointments</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered table-striped text-white">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Patient</th>
                            <th>Doctor</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Status</th>
                            <th>Actions</th>    
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        include './database/db.php';

                        $query = "SELECT a.appointment_id, f.name AS patient_name, u.fullname AS doctor_name, 
                                         a.appointment_date, a.appointment_time, a.status
                                  FROM appointments a
                                  JOIN fill f ON a.patient_id = f.patient_id
                                  JOIN users u ON a.doctor_id = u.user_id";

                        $result = $conn->query($query);

                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>
                                    <td>{$row['appointment_id']}</td>
                                    <td>{$row['patient_name']}</td>
                                    <td>{$row['doctor_name']}</td>
                                    <td>{$row['appointment_date']}</td>
                                    <td>" . date("h:i A", strtotime($row['appointment_time'])) . "</td>
                                    <td>{$row['status']}</td>
                                    <td>";
                                    
                                if ($row['status'] === 'Pending') {
                                    echo "<form action='handlers/confirm_appointment.php' method='POST' style='display:inline-block;'>
                                            <input type='hidden' name='appointment_id' value='{$row['appointment_id']}'>
                                            <button type='submit' class='btn btn-success btn-sm'>Confirm</button>
                                          </form>";
                                }
                                
                                echo "  <button class='btn btn-danger btn-sm' onclick='deleteAppointment({$row['appointment_id']})'>Delete</button>
                                    </td>
                                </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='7' class='text-center'>No appointments found</td></tr>";
                        }

                        $conn->close();
                        ?>
                    </tbody>
                </table>
                <hr>
                <button type="button" class="btn btn-primary w-100 mt-2" data-bs-toggle="modal" data-bs-target="#confirmedAppointmentsModal">
                    View Comfirmed Appointments
                </button>
            </div>
        </div>
    </div>
</div>
