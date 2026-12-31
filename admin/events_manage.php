<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}
require_once '../config/database.php';

// Handle event creation and editing
if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($_POST['action'] ?? '', ['add_event', 'update_event'], true)) {
    $values = [
        trim($_POST['title'] ?? ''),
        trim($_POST['description'] ?? ''),
        $_POST['event_date'] ?? '',
        trim($_POST['location'] ?? ''),
        (int) ($_POST['category_id'] ?? 0),
        (float) ($_POST['price'] ?? 0),
        (int) ($_POST['max_capacity'] ?? 0)
    ];

    if ($values[0] === '' || $values[2] === '' || $values[3] === '' || $values[4] < 1 || $values[5] < 0 || $values[6] < 1) {
        http_response_code(400);
        exit('Provide a title, date, location, valid category, non-negative price, and positive capacity.');
    }

    if ($_POST['action'] === 'update_event') {
        $stmt = $pdo->prepare('UPDATE events SET title = ?, description = ?, event_date = ?, location = ?, category_id = ?, price = ?, max_capacity = ? WHERE id = ?');
        $stmt->execute(array_merge($values, [(int) ($_POST['id'] ?? 0)]));
    } else {
        $stmt = $pdo->prepare('INSERT INTO events (title, description, event_date, location, category_id, price, max_capacity) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute($values);
    }

    header('Location: events_manage.php');
    exit;
}

// Handle Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM events WHERE id = ?");
    $stmt->execute([(int) $_POST['delete']]);
    header("Location: events_manage.php");
    exit;
}

// Fetch Data
$events = $pdo->query("SELECT e.*, c.name as category_name FROM events e LEFT JOIN categories c ON e.category_id = c.id ORDER BY event_date DESC")->fetchAll();
$categories = $pdo->query("SELECT * FROM categories")->fetchAll();
$editingEvent = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM events WHERE id = ?');
    $stmt->execute([(int) $_GET['edit']]);
    $editingEvent = $stmt->fetch();
    if (!$editingEvent) {
        http_response_code(404);
        exit('Event not found.');
    }
}
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <title>Manage Events | Admin</title>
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
                    <button class="btn btn-neon fw-bold" data-bs-toggle="modal" data-bs-target="#eventModal">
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
                                        <a href="events_manage.php?edit=<?= $event['id'] ?>" class="btn btn-sm btn-outline-info me-1"><i class="fas fa-edit"></i></a>
                                        <form method="POST" class="d-inline" onsubmit="return confirm('Terminate this event protocol?')">
<?= csrf_field() ?>
<button type="submit" name="delete" value="<?= (int) $event['id'] ?>" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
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

    <!-- Event Form Modal -->
    <div class="modal fade" id="eventModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content bg-dark border-neon text-white">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title font-display"><?= $editingEvent ? 'EDIT EVENT' : 'INITIALIZE EVENT' ?></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
<?= csrf_field() ?>
                    <div class="modal-body">
                        <input type="hidden" name="action" value="<?= $editingEvent ? 'update_event' : 'add_event' ?>">
                        <?php if ($editingEvent): ?>
                            <input type="hidden" name="id" value="<?= $editingEvent['id'] ?>">
                        <?php endif; ?>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="field-title" class="text-neon small">TITLE</label>
                                <input id="field-title" type="text" name="title" value="<?= htmlspecialchars($editingEvent['title'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                    class="form-control bg-black text-white border-secondary" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="field-category-id" class="text-neon small">CATEGORY</label>
                                <select id="field-category-id" name="category_id" class="form-select bg-black text-white border-secondary">
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= $cat['id'] ?>" <?= (int) ($editingEvent['category_id'] ?? 0) === (int) $cat['id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="field-event-date" class="text-neon small">DATE & TIME</label>
                                <input id="field-event-date" type="datetime-local" name="event_date" value="<?= $editingEvent ? date('Y-m-d\TH:i', strtotime($editingEvent['event_date'])) : '' ?>"
                                    class="form-control bg-black text-white border-secondary" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="field-location" class="text-neon small">LOCATION</label>
                                <input id="field-location" type="text" name="location" value="<?= htmlspecialchars($editingEvent['location'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                    class="form-control bg-black text-white border-secondary" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="field-price" class="text-neon small">PRICE ($)</label>
                                <input id="field-price" type="number" min="0" step="0.01" name="price"
                                    class="form-control bg-black text-white border-secondary" value="<?= htmlspecialchars((string) ($editingEvent['price'] ?? '0.00'), ENT_QUOTES, 'UTF-8') ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="field-max-capacity" class="text-neon small">CAPACITY</label>
                                <input id="field-max-capacity" type="number" min="1" name="max_capacity"
                                    class="form-control bg-black text-white border-secondary" value="<?= (int) ($editingEvent['max_capacity'] ?? 100) ?>" required>
                            </div>
                            <div class="col-12 mb-3">
                                <label for="field-description" class="text-neon small">DESCRIPTION</label>
                                <textarea id="field-description" name="description" class="form-control bg-black text-white border-secondary"
                                    rows="4"><?= htmlspecialchars($editingEvent['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-secondary">
                        <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">CANCEL</button>
                        <button type="submit" class="btn btn-neon fw-bold"><?= $editingEvent ? 'SAVE EVENT' : 'EXECUTE LAUNCH' ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
    <?php if ($editingEvent): ?>
        <script>new bootstrap.Modal(document.getElementById('eventModal')).show();</script>
    <?php endif; ?>
</body>

</html>