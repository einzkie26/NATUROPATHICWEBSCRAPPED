<script src="./js/bootstrap.bundle.min.js"></script>
    <script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v15.0" nonce="XYZ"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
    AOS.init();
</script>
<script>
    document.getElementById("fillUpForm").addEventListener("input", function () {
    let allFilled = true;
    document.querySelectorAll("#fillUpForm input").forEach(input => {
        if (!input.value.trim()) {
            allFilled = false;
        }
    });

    if (allFilled) {
        document.getElementById("healthComplaintsSection").style.display = "block";
    }
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var signUpModal = document.getElementById('signUpModal');
    var signInModal = document.getElementById('signInModal');

    function removeBackdrops() {
        document.querySelectorAll('.modal-backdrop, .offcanvas-backdrop').forEach(backdrop => backdrop.remove());
        document.body.classList.remove('modal-open'); // Prevent Bootstrap from thinking a modal is still open
    }

    signUpModal.addEventListener('hidden.bs.modal', function () {
        removeBackdrops();
    });

    signInModal.addEventListener('hidden.bs.modal', function () {
        removeBackdrops();
    });

    document.querySelector('[data-bs-target="#signInModal"]').addEventListener('click', function (e) {
        var signUp = bootstrap.Modal.getInstance(signUpModal);
        if (signUp) signUp.hide();
        setTimeout(() => {
            var signIn = new bootstrap.Modal(signInModal);
            signIn.show();
        }, 500);
    });

    document.querySelector('[data-bs-target="#signUpModal"]').addEventListener('click', function (e) {
        var signIn = bootstrap.Modal.getInstance(signInModal);
        if (signIn) signIn.hide();
        setTimeout(() => {
            var signUp = new bootstrap.Modal(signUpModal);
            signUp.show();
        }, 500);
    });
});

function editAppointment(appointmentId) {
    fetch(`handlers/get_appointment.php?appointment_id=${appointmentId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('edit_appointment_id').value = data.appointment_id;
                document.getElementById('edit_patient_id').value = data.patient_id;
                document.getElementById('edit_doctor_id').value = data.doctor_id;
                document.getElementById('edit_appointment_date').value = data.appointment_date;
                document.getElementById('edit_appointment_time').value = data.appointment_time;
                document.getElementById('edit_status').value = data.status;
                
                new bootstrap.Modal(document.getElementById('editAppointmentModal')).show();
            } else {
                alert("Failed to fetch appointment details.");
            }
        });
}

function deleteAppointment(appointmentId) {
    if (confirm("Are you sure you want to delete this appointment?")) {
        fetch(`handlers/delete_appointment.php?appointment_id=${appointmentId}`)
            .then(response => response.text())
            .then(result => {
                alert(result);
                location.reload();
            });
    }
}


function prescribeMedicine(appointmentId, patientName) {
    document.getElementById('appointment_id').value = appointmentId;
    document.getElementById('patient_name').value = patientName;

    var prescribeModal = new bootstrap.Modal(document.getElementById('prescribeMedicineModal'));
    prescribeModal.show();
}
</script>
<script>
document.getElementById("addMedicine").addEventListener("click", function() {
    let newEntry = document.querySelector(".medicine-entry").cloneNode(true);
    
    newEntry.querySelectorAll("textarea, input").forEach(input => input.value = ""); 
    
    document.getElementById("medicine_fields").appendChild(newEntry);
});

document.getElementById("medicine_fields").addEventListener("click", function(e) {
    if (e.target.classList.contains("remove-medicine")) {
        let medicineEntries = document.querySelectorAll(".medicine-entry");
        if (medicineEntries.length > 1) {
            e.target.closest(".medicine-entry").remove();
        }
    }
});

document.addEventListener("DOMContentLoaded", function() {
    let otherCheckbox = document.getElementById("otherComplaintCheckbox");
    let otherField = document.getElementById("otherHealthComplaint");

    otherCheckbox.addEventListener("change", function() {
        if (this.checked) {
            otherField.style.display = "block";
            otherField.setAttribute("required", "true");
        } else {
            otherField.style.display = "none";
            otherField.removeAttribute("required");
            otherField.value = "";
        }
    });
});
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script> 
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $("#loadList").click(function() {
        $("#contentSection").load("./assets/content/list_users_patients.php", function() {
            $("#backToHome").show();
        });
    });

    $(document).on("click", "#backToHome", function() {
        $("#contentSection").html(`
            <?php include './assets/content/introduction.php'; ?>
            <?php include './assets/content/carousel.php'; ?>
            <?php include './assets/content/updates.php'; ?>
        `);
        $("#backToHome").hide();
    });
});
</script>

<script>
$(document).ready(function() {
    $("#loadList").click(function() {
        $("#contentSection").load("./assets/content/list_users_patients.php", function() {
            $("#backToHome").show(); // Show Home Button
        });
    });

    $(document).on("click", "#backToHome", function() {
        $("#contentSection").html(`
            <?php include './assets/content/introduction.php'; ?>
            <?php include './assets/content/carousel.php'; ?>
            <?php include './assets/content/updates.php'; ?>
        `);
        $("#backToHome").hide();
    });

    
});

function editPatient(id, name, age, birth_date, street_address, barangay, city, zip_code, contact_no, gender, health_complaints) {
    document.getElementById("edit_patient_id").value = id;
    document.getElementById("edit_name").value = name;
    document.getElementById("edit_age").value = age;
    document.getElementById("edit_birth_date").value = birth_date;
    document.getElementById("edit_street_address").value = street_address;
    document.getElementById("edit_barangay").value = barangay;
    document.getElementById("edit_city").value = city;
    document.getElementById("edit_zipcode").value = zip_code;
    document.getElementById("edit_contact_no").value = contact_no;
    document.getElementById("edit_gender").value = gender;
    document.getElementById("edit_health_complaints").value = health_complaints;

    var modal = new bootstrap.Modal(document.getElementById("editPatientModal"));
    modal.show();
}
</script>
<script>
function confirmDelete(appointmentId) {
    if (confirm("Are you sure you want to delete this appointment?")) {
        window.location.href = "/naturopathic_php-revert/handlers/delete_appointment.php?id=" + appointmentId;
    }
}
</script>
<script>
function deletePatient(patientId) {
    if (confirm("Are you sure you want to delete this patient?")) {
        fetch('./handlers/delete_patient_handler.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'patient_id=' + patientId
        })
        .then(response => response.text())
        .then(data => {
            if (data.trim() === "success") {
                alert("Patient deleted successfully!");
                location.reload();
            } else {
                alert("Error deleting patient: " + data);
            }
        })
        .catch(error => console.error("Error:", error));
    }
}
</script>





