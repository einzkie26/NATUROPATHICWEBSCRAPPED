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
    <title>Login | Naturopathic Clinic</title>
    <link rel="stylesheet" href="./css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
</head>
<body class="bg-dark text-white" data-bs-scroll="false">

<?php include './assets/navbar_blank.php'; ?>
<?php include './assets/alert.php'; ?>
<?php include './assets/scripts.php'; ?>

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card bg-dark text-white shadow-lg p-4" style="width: 400px;" data-aos="zoom-in">
        <img src="./img/content/naturopathic_clinic-logo.png" class="img-fluid mx-auto d-block" data-aos="fade" data-aos-delay="300" width="200px" alt="">
        <h3 class="text-center mb-4" data-aos="fade-up" data-aos-delay="200">Log in</h3>
        
        <form action="./handlers/login_handler.php" method="POST" data-aos="fade" data-aos-delay="500">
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
            <a href="sign_up.php" class="text-success">Sign Up</a>
        </div>
    </div>
</div>

</body>
</html>
