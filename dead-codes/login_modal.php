<?php 
include './database/db.php'; 
?>

<div class="modal fade" id="signInModal" tabindex="-1" aria-labelledby="signInModalLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog">
        <div class="modal-content bg-dark text-white">
            <div class="modal-header">
                <h5 class="modal-title" id="signInModalLabel">Log in</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="./handlers/login_handler.php" method="POST">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email address</label>
                        <input type="email" name="email" class="form-control" id="email" placeholder="Enter email" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" id="password" placeholder="Enter password" required>
                    </div>
                    
                    <button type="submit" class="btn btn-success w-100">Log in</button>
                </form>
                
                <div class="text-center mt-3">
                    <span>Don't have an account?</span>
                    <button type="button" class="btn btn-link text-success" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#signUpModal">
                        Sign Up
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
