<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}
require_once '../config/database.php';

// Handle Add Category
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_category') {
    $stmt = $pdo->prepare("INSERT INTO categories (name, color_hex) VALUES (?, ?)");
    try {
        $stmt->execute([$_POST['name'], $_POST['color_hex']]);
    } catch (PDOException $e) {
        // Handle unique constraint error
    }
    header("Location: categories_manage.php");
    exit;
}

// Handle Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->execute([(int) $_POST['delete']]);
    header("Location: categories_manage.php");
    exit;
}

$categories = $pdo->query("SELECT * FROM categories")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <title>Manage Categories | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous">
</head>

<body class="bg-black">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark border-bottom border-neon">
        <div class="container-fluid">
            <a class="navbar-brand font-display text-white" href="dashboard.php">HUB<span
                    class="text-neon">ADMIN</span></a>
            <a href="logout.php" class="btn btn-sm btn-neon text-dark fw-bold">Logout</a>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-md-2 d-none d-md-block">
                <div class="list-group rounded-0">
                    <a href="dashboard.php"
                        class="list-group-item list-group-item-action bg-dark text-white border-secondary">Dashboard</a>
                    <a href="events_manage.php"
                        class="list-group-item list-group-item-action bg-dark text-white border-secondary">Events</a>
                    <a href="registrations_manage.php"
                        class="list-group-item list-group-item-action bg-dark text-white border-secondary">Registrations</a>
                    <a href="categories_manage.php"
                        class="list-group-item list-group-item-action active bg-neon border-neon text-dark fw-bold">Categories</a>
                </div>
            </div>

            <div class="col-md-10">
                <div class="row">
                    <div class="col-md-4">
                        <div class="card bg-dark border-neon p-3 h-100">
                            <h5 class="text-white font-display mb-3">ADD CATEGORY</h5>
                            <form method="POST">
<?= csrf_field() ?>
                                <input type="hidden" name="action" value="add_category">
                                <div class="mb-3">
                                    <label for="field-name" class="text-neon small">NAME</label>
                                    <input id="field-name" type="text" name="name"
                                        class="form-control bg-black text-white border-secondary" required>
                                </div>
                                <div class="mb-3">
                                    <label for="field-color-hex" class="text-neon small">COLOR (HEX)</label>
                                    <input id="field-color-hex" type="color" name="color_hex"
                                        class="form-control form-control-color bg-black border-secondary w-100"
                                        value="#FF6A00">
                                </div>
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-neon fw-bold">CREATE TAG</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="col-md-8">
                        <div class="table-responsive">
                            <table class="table table-dark table-hover border-secondary">
                                <thead>
                                    <tr>
                                        <th class="text-neon">ID</th>
                                        <th class="text-neon">NAME</th>
                                        <th class="text-neon">COLOR</th>
                                        <th class="text-neon">ACTIONS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($categories as $cat): ?>
                                        <tr>
                                            <td><?= $cat['id'] ?></td>
                                            <td><?= htmlspecialchars($cat['name']) ?></td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div
                                                        style="width: 20px; height: 20px; background-color: <?= $cat['color_hex'] ?>; margin-right: 10px; border: 1px solid #fff;">
                                                    </div>
                                                    <?= $cat['color_hex'] ?>
                                                </div>
                                            </td>
                                            <td>
                                                <form method="POST" class="d-inline" onsubmit="return confirm('Delete this category?')">
<?= csrf_field() ?>
<button type="submit" name="delete" value="<?= (int) $cat['id'] ?>" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
</form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>