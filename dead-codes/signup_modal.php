<?php 
include './database/db.php';
?>

<div class="modal fade" id="signUpModal" aria-labelledby="signUpModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content bg-dark text-white">
            <div class="modal-header">
                <h5 class="modal-title" id="signUpModalLabel">Sign Up</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="handlers/reg_handler.php" method="POST">
                    <div class="mb-3">
                        <label for="firstname" class="form-label">First Name</label>
                        <input type="text" name="firstname" class="form-control" id="firstname" 
                               value="<?= htmlspecialchars($_SESSION['form_data']['firstname'] ?? '') ?>" 
                               placeholder="Enter your first name" required>
                    </div>

                    <div class="mb-3">
                        <label for="middlename" class="form-label">Middle Name (Optional)</label>
                        <input type="text" name="middlename" class="form-control" id="middlename" 
                               value="<?= htmlspecialchars($_SESSION['form_data']['middlename'] ?? '') ?>" 
                               placeholder="Enter your middle name">
                    </div>

                    <div class="mb-3">
                        <label for="lastname" class="form-label">Last Name</label>
                        <input type="text" name="lastname" class="form-control" id="lastname" 
                               value="<?= htmlspecialchars($_SESSION['form_data']['lastname'] ?? '') ?>" 
                               placeholder="Enter your last name" required>
                    </div>

                    <div class="mb-3">
                        <label for="emailSignup" class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" id="emailSignup" 
                               value="<?= htmlspecialchars($_SESSION['form_data']['email'] ?? '') ?>" 
                               placeholder="Enter email" required>
                    </div>

                    <div class="mb-3">
                        <label for="passwordSignup" class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" id="passwordSignup" 
                               placeholder="Create a password" required>
                    </div>

                    <div class="mb-3">
                        <label for="confirmPassword" class="form-label">Confirm Password</label>
                        <input type="password" name="confirmPassword" class="form-control" id="confirmPassword" 
                               placeholder="Confirm password" required>
                    </div>

                    <div class="mb-3">
                        <label for="role" class="form-label">Role</label>
                        <select class="form-select" id="role" name="role" required>
                            <option value="Staff">Staff</option>
                            <option value="Doctor">Doctor</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-success w-100">Sign Up</button>
                </form>

                <div class="text-center mt-3">
                    <span>Already have an account?</span>
                    <button type="button" class="btn btn-link text-success" data-bs-toggle="modal" data-bs-target="#signInModal">
                        Log in
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

