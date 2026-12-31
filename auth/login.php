<?php
session_start();
require_once '../config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username_or_email = trim($_POST['email']); // Can be username or email
    $password = $_POST['password'];

    $is_admin = false;
    $user = null;

    // First, try to login as ADMIN (check users table)
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username_or_email]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password_hash'])) {
        // Admin login successful
        $is_admin = true;
        session_regenerate_id(true);
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        header("Location: ../admin/dashboard.php");
        exit;
    }

    // If not admin, try to login as REGULAR USER (check users_public table)
    $stmt = $pdo->prepare("SELECT * FROM users_public WHERE email = ?");
    $stmt->execute([$username_or_email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        // User login successful
        session_regenerate_id(true);
        $_SESSION['user_logged_in'] = true;
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['full_name'];
        $_SESSION['user_email'] = $user['email'];
        header("Location: dashboard.php");
        exit;
    }

    // If neither admin nor user, show error
    $error = "Invalid credentials. Please check your username/email and password.";
}
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <title>Login | IT Hub Marocain</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body class="bg-black vh-100 d-flex align-items-center justify-content-center">

    <div class="tech-grid"></div>

    <div class="container" style="max-width: 400px;">
        <div class="card bg-dark border-neon p-4 shadow-lg">
            <div class="card-body">
                <h2 class="font-display text-white mb-4 text-center">LOGIN</h2>

                <?php if ($error): ?>
                    <div class="alert alert-danger bg-transparent text-danger border-danger small mb-4"><?= $error ?></div>
                <?php endif; ?>

                <form method="POST">
<?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="field-email" class="text-neon small">USERNAME / EMAIL</label>
                        <input id="field-email" type="text" name="email"
                            class="form-control bg-black text-white border-secondary rounded-0" 
                            placeholder="admin or user@example.com" required>
                    </div>
                    <div class="mb-4">
                        <label for="field-password" class="text-neon small">PASSWORD</label>
                        <input id="field-password" type="password" name="password"
                            class="form-control bg-black text-white border-secondary rounded-0" required>
                    </div>
                    <button type="submit" class="btn btn-neon w-100 fw-bold">ACCESS SYSTEM</button>
                    <div class="mt-3 text-center">
                        <a href="register.php" class="text-muted small text-decoration-none">Create new account</a>
                        <span class="text-secondary mx-2">|</span>
                        <a href="../index.php" class="text-muted small text-decoration-none">Back to site</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>

</html>