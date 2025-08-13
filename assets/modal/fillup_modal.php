<div class="modal fade" id="fillUpModal" tabindex="-1" aria-labelledby="fillUpModalLabel" aria-modal="true" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content bg-dark text-white">
            <div class="modal-header">
                <h5 class="modal-title" id="fillUpModalLabel">Fill Up Patient Information</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="fillUpForm" action="handlers/fill_patients_handler.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" class="form-control bg-dark text-white" name="fullName" id="fullName" required   ">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Age</label>
                        <input type="number" class="form-control bg-dark text-white" name="age" min="1" id="age" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Birth Date</label>
                        <input type="date" class="form-control bg-dark text-white" name="birthDate" id="birthDate" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Street Address</label>
                        <input type="text" class="form-control bg-dark text-white" name="streetAddress" id="streetAddress" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Barangay</label>
                        <select class="form-select bg-dark text-white" name="barangay" id="barangay" required>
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
                        <label class="form-label">City</label>
                        <input type="text" class="form-control bg-dark text-white" name="city" id="city" value="Davao" readonly required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">ZIP Code</label>
                        <input type="text" class="form-control bg-dark text-white" name="zipCode" value="8000" id="zipCode" readonly required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Contact No.</label>
                        <input type="text" class="form-control bg-dark text-white" name="contactNo" id="contactNo" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Gender</label>
                        <div class="btn-group w-100" role="group" required>
                            <input type="radio" class="btn-check" name="gender" id="male" value="Male" required>
                            <label class="btn btn-outline-light" for="male">
                                <i class="fas fa-mars"></i> Male
                            </label>

                            <input type="radio" class="btn-check" name="gender" id="female" value="Female" required>
                            <label class="btn btn-outline-light" for="female">
                                <i class="fas fa-venus"></i> Female
                            </label>
                        </div>
                    </div>

                    <div class="mb-3" id="healthComplaintsSection">
                        <label class="form-label">Health Complaints</label>

                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="healthComplaints[]" value="Headache" id="headache">
                            <label class="form-check-label" for="headache">Headache</label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="healthComplaints[]" value="Fever" id="fever">
                            <label class="form-check-label" for="fever">Fever</label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="healthComplaints[]" value="Cough" id="cough">
                            <label class="form-check-label" for="cough">Cough</label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="healthComplaints[]" value="Cold" id="cold">
                            <label class="form-check-label" for="cold">Cold</label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="healthComplaints[]" value="Body Pain" id="bodyPain">
                            <label class="form-check-label" for="bodyPain">Body Pain</label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="otherComplaintCheckbox">
                            <label class="form-check-label" for="otherComplaintCheckbox">Other</label>
                        </div>

                        <input type="text" class="form-control mt-2" name="otherHealthComplaint" id="otherHealthComplaint" placeholder="Specify other complaint">
                    </div>

                    <button type="submit" class="btn btn-success w-100">Submit</button>
                </form>
            </div>
        </div>
    </div>
</div>
