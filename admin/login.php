<?php
session_start();
require_once '../config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $adminUsername = getenv('ADMIN_USERNAME');
    $adminPassword = getenv('ADMIN_PASSWORD');

    if ($adminUsername !== false && $adminPassword !== false
        && hash_equals($adminUsername, $username)
        && hash_equals($adminPassword, $password)) {
        session_regenerate_id(true);
        $_SESSION['admin_logged_in'] = true;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Access denied. Check the configured administrator credentials.";
    }
}
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | IT Hub Marocain</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body class="bg-black vh-100 d-flex align-items-center justify-content-center overflow-hidden">

    <div class="tech-grid"></div>

    <div class="container text-center" style="max-width: 400px;">
        <div class="card bg-dark border-neon p-4 shadow-lg position-relative">
            <div class="card-body">
                <h2 class="font-display text-white mb-4">SYSTEM LOGIN</h2>

                <?php if ($error): ?>
                    <div class="alert alert-danger bg-transparent text-danger border-danger small mb-4"><?= $error ?></div>
                <?php endif; ?>

                <form method="POST">
<?= csrf_field() ?>
                    <div class="mb-3 text-start">
                        <label for="field-username" class="text-neon small">USERNAME</label>
                        <input id="field-username" type="text" name="username"
                            class="form-control bg-black text-white border-secondary rounded-0" placeholder="admin">
                    </div>
                    <div class="mb-4 text-start">
                        <label for="field-password" class="text-neon small">PASSWORD</label>
                        <input id="field-password" type="password" name="password"
                            class="form-control bg-black text-white border-secondary rounded-0" placeholder="••••••••">
                    </div>
                    <button type="submit" class="btn btn-neon w-100 fw-bold">AUTHENTICATE</button>
                    <div class="mt-3">
                        <a href="../index.php" class="text-muted small text-decoration-none">Back to Portal</a>
                    </div>
                </form>
            </div>

            <!-- Tech decoration -->
            <div class="position-absolute top-0 start-0 p-2 text-neon small font-monospace">V.1.0</div>
            <div class="position-absolute bottom-0 end-0 p-2 text-neon small font-monospace">SECURE</div>
        </div>
    </div>

</body>

</html>