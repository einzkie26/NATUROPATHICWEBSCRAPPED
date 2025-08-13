<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/bootstrap.min.css">
    <link rel="stylesheet" href="./native-css/style.css">
    <title>Document</title>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-success px-3" data-aos="fade-down">
        <button class="btn btn-sm btn-success me-2 sidebar-btn" data-bs-toggle="offcanvas" data-bs-target="#sidebar">
            <img src="./img/icons/sidebar-btn.png" alt="Menu">
        </button>

        <div class="d-flex flex-column">
            <a class="navbar-brand fw-bold text-white" href="#backToHome">Doc Laguit Naturopathic Clinic</a>
            <span class="text-white small">Since 2004</span>
        </div>

        <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav">
                <?php if (isset($_SESSION["user_id"])): ?>
                    <li class="nav-item">
                        <span class="nav-link text-white" data-aos="fade-left" data-aos-delay="500">Welcome, <?= htmlspecialchars($_SESSION["role"]) ?> <?= htmlspecialchars($_SESSION["username"]) ?>! |</span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-danger" href="#" data-bs-toggle="modal" data-bs-target="#logoutModal">
                            Logout
                        </a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="log_in.php">Log in</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>
    <?php include './assets/scripts.php'; ?>
</body>
</html>