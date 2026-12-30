<?php
require_once '../config/database.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $full_name = trim($_POST['full_name']);

    if ($email && $password && $full_name) {
        try {
            $stmt = $pdo->prepare("INSERT INTO users_public (email, password_hash, full_name) VALUES (?, ?, ?)");
            $stmt->execute([$email, password_hash($password, PASSWORD_DEFAULT), $full_name]);
            $success = "Account created! You can now login.";
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $error = "Email already registered.";
            } else {
                $error = "Registration failed.";
            }
        }
    } else {
        $error = "All fields required.";
    }
}
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <title>Register | IT Hub Marocain</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body class="bg-black vh-100 d-flex align-items-center justify-content-center">

    <div class="tech-grid"></div>

    <div class="container" style="max-width: 450px;">
        <div class="card bg-dark border-neon p-4 shadow-lg">
            <div class="card-body">
                <h2 class="font-display text-white mb-4 text-center">CREATE ACCOUNT</h2>

                <?php if ($error): ?>
                    <div class="alert alert-danger bg-transparent text-danger border-danger small mb-4"><?= $error ?></div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success bg-transparent text-success border-success small mb-4"><?= $success ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
<?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="field-full-name" class="text-neon small">FULL NAME</label>
                        <input id="field-full-name" type="text" name="full_name"
                            class="form-control bg-black text-white border-secondary rounded-0" required>
                    </div>
                    <div class="mb-3">
                        <label for="field-email" class="text-neon small">EMAIL</label>
                        <input id="field-email" type="email" name="email"
                            class="form-control bg-black text-white border-secondary rounded-0" required>
                    </div>
                    <div class="mb-4">
                        <label for="field-password" class="text-neon small">PASSWORD</label>
                        <input id="field-password" type="password" name="password"
                            class="form-control bg-black text-white border-secondary rounded-0" required>
                    </div>
                    <button type="submit" class="btn btn-neon w-100 fw-bold">INITIALIZE ACCOUNT</button>
                    <div class="mt-3 text-center">
                        <a href="login.php" class="text-muted small text-decoration-none">Already have an account?
                            Login</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>

</html>