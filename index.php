<?php 
session_start();
include './database/db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/bootstrap.min.css">
    <link rel="stylesheet" href="./native-css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
    <title>Doc Laguit Naturopathic Clinic</title>
</head>
<body>

<?php include './assets/navbar.php'; ?>
<?php include './assets/alert.php'; ?>
<?php include './assets/sidebar.php'; ?>
<div id="contentSection">
    <?php include './assets/content/introduction.php'; ?>
    <?php include './assets/content/carousel.php'; ?>
    <?php include './assets/content/updates.php'; ?>
</div>
<?php include './assets/footer.php'; ?>
    

<?php include './assets/modal/fillup_modal.php'; ?>
<?php include './assets/modal/contact_modal.php'; ?>
<?php include './assets/scripts.php'; ?>
<?php include './assets/modal/user_preferences_modal.php'; ?>
<?php include './assets/modal/logout_modal.php'; ?>
<?php include './assets/modal/edit_patient_modal.php'; ?>
</body>
</html>
