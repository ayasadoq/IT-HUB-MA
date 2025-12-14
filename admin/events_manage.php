<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}
require_once '../config/database.php';

// Handle Form Submission (Add Event)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_event') {
    $stmt = $pdo->prepare("INSERT INTO events (title, description, event_date, location, category_id, price, max_capacity) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $_POST['title'],
        $_POST['description'],
        $_POST['event_date'],
        $_POST['location'],
        $_POST['category_id'],
        $_POST['price'],
        $_POST['max_capacity']
    ]);
    header("Location: events_manage.php");
    exit;
}

// Handle Delete
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM events WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: events_manage.php");
    exit;
}

// Fetch Data
$events = $pdo->query("SELECT e.*, c.name as category_name FROM events e LEFT JOIN categories c ON e.category_id = c.id ORDER BY event_date DESC")->fetchAll();
$categories = $pdo->query("SELECT * FROM categories")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <title>Manage Events | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
                        class="list-group-item list-group-item-action bg-dark text-white border-secondary">
                        <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                    </a>
                    <a href="events_manage.php"
                        class="list-group-item list-group-item-action active bg-neon border-neon text-dark fw-bold">
                        <i class="fas fa-calendar-alt me-2"></i> Events
                    </a>
                    <a href="registrations_manage.php"
                        class="list-group-item list-group-item-action bg-dark text-white border-secondary">
                        <i class="fas fa-users me-2"></i> Registrations
                    </a>
                    <a href="categories_manage.php"
                        class="list-group-item list-group-item-action bg-dark text-white border-secondary">
                        <i class="fas fa-tags me-2"></i> Categories
                    </a>
                </div>
            </div>

            <div class="col-md-10">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="text-white font-display">EVENT PROTOCOLS</h2>
                    <button class="btn btn-neon fw-bold" data-bs-toggle="modal" data-bs-target="#addEventModal">
                        <i class="fas fa-plus me-2"></i> INITIALIZE NEW EVENT
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table table-dark table-hover border-secondary">
                        <thead>
                            <tr>
                                <th class="text-neon">ID</th>
                                <th class="text-neon">TITLE</th>
                                <th class="text-neon">DATE</th>
                                <th class="text-neon">LOCATION</th>
                                <th class="text-neon">CATEGORY</th>
                                <th class="text-neon">ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($events as $event): ?>
                                <tr>
                                    <td><?= $event['id'] ?></td>
                                    <td><?= htmlspecialchars($event['title']) ?></td>
                                    <td><?= date('Y-m-d', strtotime($event['event_date'])) ?></td>
                                    <td><?= htmlspecialchars($event['location']) ?></td>
                                    <td><span class="badge"
                                            style="background-color: #333; border: 1px solid #555;"><?= htmlspecialchars($event['category_name']) ?></span>
                                    </td>
                                    <td>
                                        <a href="#" class="btn btn-sm btn-outline-info me-1"><i class="fas fa-edit"></i></a>
                                        <a href="events_manage.php?delete=<?= $event['id'] ?>"
                                            class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('Terminate this event protocol?')"><i
                                                class="fas fa-trash"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Event Modal -->
    <div class="modal fade" id="addEventModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content bg-dark border-neon text-white">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title font-display">INITIALIZE EVENT</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="add_event">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="text-neon small">TITLE</label>
                                <input type="text" name="title"
                                    class="form-control bg-black text-white border-secondary" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-neon small">CATEGORY</label>
                                <select name="category_id" class="form-select bg-black text-white border-secondary">
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-neon small">DATE & TIME</label>
                                <input type="datetime-local" name="event_date"
                                    class="form-control bg-black text-white border-secondary" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-neon small">LOCATION</label>
                                <input type="text" name="location"
                                    class="form-control bg-black text-white border-secondary" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-neon small">PRICE ($)</label>
                                <input type="number" step="0.01" name="price"
                                    class="form-control bg-black text-white border-secondary" value="0.00">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-neon small">CAPACITY</label>
                                <input type="number" name="max_capacity"
                                    class="form-control bg-black text-white border-secondary" value="100">
                            </div>
                            <div class="col-12 mb-3">
                                <label class="text-neon small">DESCRIPTION</label>
                                <textarea name="description" class="form-control bg-black text-white border-secondary"
                                    rows="4"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-secondary">
                        <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">CANCEL</button>
                        <button type="submit" class="btn btn-neon fw-bold">EXECUTE LAUNCH</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>