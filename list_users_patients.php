<?php
session_start();
include './database/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: log_in.php");
    exit();
}

$userQuery = "SELECT user_id, firstname, middlename, lastname, email, role, created_at FROM users";
$userResult = $conn->query($userQuery);
$patientQuery = "SELECT patient_id, name, age, birth_date, street_address, barangay, city, zip_code, contact_no, gender, health_complaints, created_at FROM fill";
$patientResult = $conn->query($patientQuery);
$patientResult = $conn->query("CALL GetPatients()");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
    <title>List of Users and Patients</title>
</head>
<body>
<?php include './assets/navbar_nosidebar.php'; ?>
<?php include './assets/scripts.php'; ?>
<?php include './assets/alert.php'; ?>

<div id="usersAndPatientsSection" class="container mt-4">
    <a href="index.php" class="btn btn-outline-light mb-3">Back to Home</a>
    <h2 class="text-center" data-aos="fade-up">List of Users and Patients</h2>

    <input type="text" id="searchInput" class="form-control mb-3" data-aos="fade" placeholder="Search users or patients..." onkeyup="filterTable()">

    <h4 class="mt-4">Users (Doctors & Staff)</h4>
    <div class="table-responsive" data-aos="fade">
        <table class="table table-dark table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Created At</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $userResult->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row["user_id"]; ?></td>
                        <td><?= $row["firstname"] . " " . $row["middlename"] . " " . $row["lastname"]; ?></td>
                        <td><?= $row["email"]; ?></td>
                        <td><?= $row["role"]; ?></td>
                        <td><?= $row["created_at"]; ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <div class="container mt-4">
        <h2 class="text-center">List of Patients</h2>
        <div class="table-responsive" data-aos="fade">
            <table class="table table-dark table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Age</th>
                        <th>Birth Date</th>
                        <th>Address</th>
                        <th>Contact No.</th>
                        <th>Gender</th>
                        <th>Health Complaints</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $patientResult->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row["patient_id"]; ?></td>
                            <td><?= htmlspecialchars($row["name"]); ?></td>
                            <td><?= $row["age"]; ?></td>
                            <td><?= $row["birth_date"]; ?></td>
                            <td><?= htmlspecialchars($row["street_address"]); ?>, <?= $row["barangay"]; ?>, <?= $row["city"]; ?>, <?= $row["zip_code"];  ?></td>
                            <td><?= $row["contact_no"]; ?></td>
                            <td><?= $row["gender"]; ?></td>
                            <td><?= htmlspecialchars($row["health_complaints"] ?: 'None'); ?></td>
                            <td>
                                <button class="btn btn-warning btn-sm" onclick="editPatient(<?= $row['patient_id']; ?>, '<?= htmlspecialchars($row['name']); ?>', <?= $row['age']; ?>, '<?= $row['birth_date']; ?>', '<?= htmlspecialchars($row['street_address']); ?>', '<?= $row['barangay']; ?>', '<?= $row['city']; ?>', '<?= $row['zip_code']; ?>', '<?= $row['contact_no']; ?>', '<?= $row['gender']; ?>', '<?= htmlspecialchars($row['health_complaints']); ?>')">Edit</button>
                                <button class="btn btn-danger btn-sm" onclick="deletePatient(<?= $row['patient_id']; ?>)">Delete</button>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>


<div class="modal fade" id="editPatientModal" tabindex="-1" aria-labelledby="editPatientModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content bg-dark text-white">
            <div class="modal-header">
                <h5 class="modal-title" id="editPatientModalLabel">Edit Patient</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editPatientForm" action="handlers/update_patient_handler.php" method="POST">
                    <input type="hidden" name="patient_id" id="edit_patient_id">

                    <div class="mb-3">
                        <label for="edit_name" class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control bg-dark text-white" id="edit_name" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_age" class="form-label">Age</label>
                        <input type="number" name="age" class="form-control bg-dark text-white" min="1" id="edit_age" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_birth_date" class="form-label">Birth Date</label>
                        <input type="date" name="birth_date" class="form-control bg-dark text-white" id="edit_birth_date" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_street_address" class="form-label">Street Address</label>
                        <input type="text" name="street_address" class="form-control bg-dark text-white" id="edit_street_address" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_barangay" class="form-label">Barangay</label>
                        <select class="form-select bg-dark text-white" name="barangay" id="edit_barangay" required>
                            <option value="">Select Barangay</option>
                            <?php
                            $barangays = [
                                "Poblacion District" => ["1-A", "2-A", "3-A", "4-A", "5-A", "6-A", "7-A", "8-A", "9-A", "10-A", "11-B", "12-B", "13-B", "14-B", "15-B", "16-B", "17-B", "18-B", "19-B", "20-B", "21-C", "22-C", "23-C", "24-C", "25-C", "26-C", "27-C", "28-C", "29-C", "30-C", "31-D", "32-D", "33-D", "34-D", "35-D", "36-D", "37-D", "38-D", "39-D", "40-D"],
                                "Talomo District" => ["Bago Aplaya", "Bago Gallera", "Baliok", "Bucana", "Catalunan Grande", "Catalunan Pequeño", "Dumoy", "Langub", "Ma-a", "Magtuod", "Matina Aplaya", "Matina Crossing", "Matina Pangi", "Talomo Proper"],
                                "Agdao District" => ["Agdao Proper", "Centro (San Juan)", "Gov. Paciano Bangoy", "Gov. Vicente Duterte", "Kap. Tomas Monteverde Sr.", "Lapu-Lapu", "Leon Garcia", "Rafael Castillo", "San Antonio", "Ubalde", "Wilfredo Aquino"],
                                "Buhangin District" => ["Acacia", "Alfonso Angliongto Sr.", "Buhangin Proper", "Cabantian", "Callawa", "Communal", "Indangan", "Mandug", "Pampanga", "Sasa", "Tigatto", "Vicente Hizon Sr.", "Waan"],
                                "Bunawan District" => ["Alejandra Navarro (Lasang)", "Bunawan Proper", "Gatungan", "Ilang", "Mahayag", "Mudiang", "Panacan", "San Isidro (Licanan)", "Tibungco"],
                                "Paquibato District" => ["Colosas", "Fatima (Benowang)", "Lumiad", "Mabuhay", "Malabog", "Mapula", "Panalum", "Pandaitan", "Paquibato Proper", "Paradise Embak", "Salapawan", "Sumimao", "Tapak"],
                                "Baguio District" => ["Baguio Proper", "Cadalian", "Carmen", "Gumalang", "Malagos", "Tambobong", "Tawan-Tawan", "Wines"],
                                "Calinan District" => ["Biao Joaquin", "Calinan Proper", "Cawayan", "Dacudao", "Dalagdag", "Dominga", "Inayangan", "Lacson", "Lamanan", "Lampianao", "Megkawayan", "Pangyan", "Riverside", "Saloy", "Sirib", "Subasta", "Talomo River", "Tamayong", "Wangan"],
                                "Marilog District" => ["Baganihan", "Bantol", "Buda", "Dalag", "Datu Salumay", "Gumitan", "Magsaysay", "Malamba", "Marilog Proper", "Salaysay", "Suawan (Tuli)", "Tamugan"],
                                "Toril District" => ["Alambre", "Atan-Awe", "Bangkas Heights", "Baracatan", "Bato", "Bayabas", "Binugao", "Camansi", "Catigan", "Crossing Bayabas", "Daliao", "Daliaon Plantation", "Eden", "Kilate", "Lizada", "Lubogan", "Marapangi", "Mulig", "Sibulan", "Sirawan", "Tagluno", "Tagurano", "Tibuloy", "Toril Proper", "Tungkalan"],
                                "Tugbok District" => ["Angalan", "Bago Oshiro", "Balenggaeng", "Biao Escuela", "Biao Guianga", "Los Amigos", "Manambulan", "Manuel Guianga", "Matina Biao", "Mintal", "New Carmen", "New Valencia", "Santo Niño", "Tacunan", "Tagakpan", "Talandang", "Tugbok Proper", "Ula"]
                            ];

                            foreach ($barangays as $district => $brgys) {
                                echo "<optgroup label='$district'>";
                                foreach ($brgys as $barangay) {
                                    echo "<option value='$barangay'>$barangay</option>";
                                }
                                echo "</optgroup>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="edit_city" class="form-label">City</label>
                        <input type="text" name="city" class="form-control bg-dark text-white" id="edit_city" readonly required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_zipcode" class="form-label">ZIP Code</label>
                        <input type="text" name="zip_code" class="form-control bg-dark text-white" id="edit_zipcode" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_contact_no" class="form-label">Contact No.</label>
                        <input type="text" name="contact_no" class="form-control bg-dark text-white" id="edit_contact_no" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_gender" class="form-label bg-dark text-white">Gender</label>
                        <select class="form-select bg-dark text-white" name="gender" id="edit_gender" required>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="edit_health_complaints" class="form-label">Health Complaints</label>
                        <textarea name="health_complaints" class="form-control bg-dark text-white" id="edit_health_complaints"></textarea>
                    </div>

                    <button type="submit" class="btn btn-success w-100">Save Changes</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include './assets/modal/logout_modal.php'; ?>


<script>
function filterTable() {
    let input = document.getElementById("searchInput").value.toLowerCase();
    let tables = document.querySelectorAll("table tbody");

    tables.forEach(tbody => {
        let rows = tbody.getElementsByTagName("tr");

        for (let row of rows) {
            let text = row.innerText.toLowerCase();
            row.style.display = text.includes(input) ? "" : "none";
        }
    });
}
</script>

<?php $conn->close(); ?>
</body>
</html>
