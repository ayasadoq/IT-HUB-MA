<?php
    $current_dir = dirname($_SERVER['SCRIPT_NAME']);
    $base_path = (strpos($current_dir, '/auth') !== false || strpos($current_dir, '/admin') !== false) ? '../' : '';
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle : 'IT Hub Marocain'; ?></title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Rajdhani:wght@300;500;700&display=swap"
        rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/style.css">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous">
</head>

<body>
    <!-- Particle Canvas -->
    <canvas id="particles-canvas"
        style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: -1; pointer-events: none;"></canvas>

    <!-- Scroll Progress Bar -->
    <div id="scroll-progress"
        style="position: fixed; top: 0; left: 0; height: 3px; background: linear-gradient(90deg, #FF6A00, #B026FF); width: 0%; z-index: 9998; box-shadow: 0 0 10px #FF6A00;">
    </div>

    <?php include 'loader.php'; ?>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg fixed-top"
        style="background: rgba(5,5,5,0.8); backdrop-filter: blur(10px); border-bottom: 1px solid rgba(255,106,0,0.2);">
        <div class="container">
            <a class="navbar-brand font-display text-white" href="<?= $base_path ?>index.php">
                <i class="fas fa-microchip text-neon me-2"></i>IT HUB <span class="text-neon">MA</span>
            </a>
            <button class="navbar-toggler border-neon" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link text-white" href="<?= $base_path ?>index.php"
                            data-i18n="nav_home">HOME</a>
                    </li>
                    <li class="nav-item"><a class="nav-link text-white" href="<?= $base_path ?>events.php"
                            data-i18n="nav_events">EVENTS</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="<?= $base_path ?>about.php"
                            data-i18n="nav_about">ABOUT</a>
                    </li>

                    <?php if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in']): ?>
                        <!-- Logged In User Menu -->
                        <li class="nav-item ms-3">
                            <a href="<?= $base_path ?>auth/dashboard.php" class="btn btn-sm btn-neon">
                                <i class="fas fa-tachometer-alt me-1"></i>DASHBOARD
                            </a>
                        </li>
                        <li class="nav-item dropdown ms-3">
                            <a class="nav-link dropdown-toggle text-neon" href="#" id="userDropdown" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-user-circle me-1"></i><?= htmlspecialchars($_SESSION['user_name']) ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end bg-dark border-neon" aria-labelledby="userDropdown">
                                <li><a class="dropdown-item text-white" href="<?= $base_path ?>auth/profile.php">
                                        <i class="fas fa-user me-2"></i>Profile
                                    </a></li>
                                <li><a class="dropdown-item text-white" href="<?= $base_path ?>auth/dashboard.php">
                                        <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                                    </a></li>
                                <li>
                                    <hr class="dropdown-divider bg-secondary">
                                </li>
                                <li><a class="dropdown-item text-danger" href="<?= $base_path ?>auth/logout.php">
                                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                                    </a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <!-- Not Logged In -->
                        <li class="nav-item ms-3">
                            <a href="<?= $base_path ?>auth/login.php"
                                class="btn btn-sm btn-outline-light border-neon text-neon" data-i18n="nav_login">LOGIN</a>
                        </li>
                    <?php endif; ?>

                    <li class="nav-item ms-3 border-start border-secondary ps-3">
                        <div class="d-flex gap-2">
                            <button class="btn btn-sm btn-link text-white text-decoration-none p-0 lang-switch fs-6"
                                data-lang="en">EN</button>
                            <span class="text-secondary">/</span>
                            <button class="btn btn-sm btn-link text-white-50 text-decoration-none p-0 lang-switch fs-6"
                                data-lang="fr">FR</button>
                        </div>
                    </li>
                    <li class="nav-item ms-3">
                        <button id="themeToggle" class="btn btn-sm btn-link text-neon p-0"><i
                                class="fas fa-sun"></i></button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div style="height: 80px;"></div> <!-- Nav Spacer -->