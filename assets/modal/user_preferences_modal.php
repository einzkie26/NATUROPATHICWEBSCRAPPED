<div class="modal fade" id="userPreferencesModal" tabindex="-1" aria-labelledby="userPreferencesModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content bg-dark text-light">
            <div class="modal-header">
                <h5 class="modal-title" id="userPreferencesModalLabel">User Preferences</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            <span class="display-6" id="username"><?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'N/A'; ?></span>
                <p><strong>Role:</strong> <span id="role"><?php echo htmlspecialchars($_SESSION["role"] ?? ''); ?></span></p>
                <p><strong>Created At:</strong> 
                <span id="created_at"><?php echo isset($_SESSION['created_at']) ? htmlspecialchars($_SESSION['created_at']) : 'N/A'; ?></span>
            </p>

            <form action="handlers/email_handler.php" method="POST">
                    <label for="new_email">Change Email:</label>
                    <input type="email" id="new_email" name="new_email" class="form-control mb-2" required>
                    <button type="submit" class="btn btn-success w-100">Update Email</button>
                </form>

                <hr class="bg-light">

                <form action="handlers/password_handler.php" method="POST">
                    <label for="current_password">Current Password:</label>
                    <input type="password" id="current_password" name="current_password" class="form-control mb-2" required>

                    <label for="new_password">New Password:</label>
                    <input type="password" id="new_password" name="new_password" class="form-control mb-2" required>

                    <label for="confirm_password">Confirm New Password:</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control mb-2" required>

                    <button type="submit" class="btn btn-success w-100">Change Password</button>
                </form>
                <hr>
                <button type="button" class="btn btn-danger w-100" data-bs-toggle="modal" data-bs-target="#deleteAccountModal">
                Delete Account
            </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="deleteAccountModal" tabindex="-1" aria-labelledby="deleteAccountModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content bg-dark text-light">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteAccountModalLabel">Confirm Account Deletion</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>⚠️ <strong>Warning:</strong> This action cannot be undone.</p>
                    <p>Please enter your password to confirm deletion.</p>

                    <form action="handlers/delete_account_handler.php" method="post">
                        <label for="password">Password:</label>
                        <input type="password" id="password" name="password" class="form-control mb-2" required>
                        <button type="submit" class="btn btn-danger w-100">Delete My Account</button>
                </form>
            </div>
        </div>
    </div>
</div>