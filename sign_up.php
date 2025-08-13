<?php 
session_start();
include './database/db.php';
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link rel="stylesheet" href="./css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
</head>
<body class="bg-dark text-white">

<?php include './assets/alert.php'; ?>
<?php include './assets/scripts.php'; ?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card bg-dark text-white" data-aos="fade-up" data-aos-delay="200">
                <div class="card-body">
                    <h2 class="text-center">Sign Up</h2>
                    <form action="handlers/reg_handler.php" method="POST" data-aos="fade" data-aos-delay="500">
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
                        <a href="log_in.php" class="btn btn-link text-success">Log in</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="path/to/bootstrap.bundle.js"></script>

</body>
</html>
