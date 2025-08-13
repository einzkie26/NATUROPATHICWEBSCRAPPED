<?php 
include './database/db.php'; ?>

<div class="offcanvas offcanvas-start bg-dark text-white" data-bs-dismiss="offcanvas" tabindex="1" id="sidebar" data-bs-backdrop="false">
        <div class="offcanvas-header">
            <img class="img-fluid mx-auto" src="../naturopathic_php-revert/img/content/naturopathic_clinic-logo.png" alt="Logo" width="200">
        
        </div>
        <div class="offcanvas-body px-0">
            <ul class="list-group text-center">
                <li class="list-group-item bg-dark border-0">
                    <a href="#" class="btn btn-outline-light w-100 btn-success" data-bs-target="#fillUpModal" data-bs-toggle="modal" data-aos="zoom-in">Fill Up</a>
                </li>
                <?php if (isset($_SESSION["user_id"])): ?>
                    <li class="list-group-item bg-dark border-0">
                    <a href="appointments.php" class="btn btn-outline-light w-100 btn-success">Appointments</a>
                </li>
                <li class="list-group-item bg-dark border-0">
                    <a href="#" class="btn btn-outline-light w-100 btn-success" data-bs-target="#userPreferencesModal" data-bs-toggle="modal">User Preferences</a>
                </li>
                <li class="list-group-item bg-dark border-0">
                    <a href="reports.php" class="btn btn-outline-light w-100 btn-success">Reports</a>
                </li>
                <li class="list-group-item bg-dark border-0">
                    <a href="list_users_patients.php" class="btn btn-outline-light w-100 btn-success">List of Patients/Users</a>
                </li>
                <?php endif; ?>
                <li class="list-group-item bg-dark border-0">
                    <a href="#" class="btn btn-outline-light w-100 btn-success">About</a>
                </li>
                <li class="list-group-item bg-dark border-0">
                    <a href="#" class="btn btn-outline-light w-100 btn-success" data-bs-toggle="modal" data-bs-target="#contactModal">Contact</a>
                </li>
            </ul>
        </div>
    </div>