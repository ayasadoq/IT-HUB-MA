<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}
require_once '../config/database.php';

// Fetch all registrations with event details
$stmt = $pdo->query("
    SELECT r.*, e.title as event_title, e.event_date, e.price
    FROM registrations r
    JOIN events e ON r.event_id = e.id
    ORDER BY r.registered_at DESC
");
$registrations = $stmt->fetchAll();

// Get statistics
$total_registrations = count($registrations);
$total_revenue = $pdo->query("SELECT SUM(e.price) FROM events e JOIN registrations r ON e.id = r.event_id")->fetchColumn() ?: 0;
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Registrations | IT Hub Marocain</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous">
</head>

<body class="bg-black">

    <!-- Admin Nav -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark border-bottom border-neon">
        <div class="container-fluid">
            <a class="navbar-brand font-display text-white" href="dashboard.php">
                <i class="fas fa-layer-group text-neon me-2"></i>HUB<span class="text-neon">ADMIN</span>
            </a>
            <div class="d-flex align-items-center">
                <span class="text-white-50 me-3 small font-monospace">SYSTEM: ONLINE</span>
                <a href="../index.php" class="btn btn-sm btn-outline-light me-2">View Site</a>
                <a href="logout.php" class="btn btn-sm btn-neon text-dark fw-bold">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 d-none d-md-block">
                <div class="list-group rounded-0">
                    <a href="dashboard.php"
                        class="list-group-item list-group-item-action bg-dark text-white border-secondary">
                        <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                    </a>
                    <a href="events_manage.php"
                        class="list-group-item list-group-item-action bg-dark text-white border-secondary">
                        <i class="fas fa-calendar-alt me-2"></i> Events
                    </a>
                    <a href="registrations_manage.php"
                        class="list-group-item list-group-item-action active bg-neon border-neon text-dark fw-bold">
                        <i class="fas fa-users me-2"></i> Registrations
                    </a>
                    <a href="categories_manage.php"
                        class="list-group-item list-group-item-action bg-dark text-white border-secondary">
                        <i class="fas fa-tags me-2"></i> Categories
                    </a>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-10">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="text-white font-display">MANAGE REGISTRATIONS</h2>
                    <a href="export.php" class="btn btn-neon">
                        <i class="fas fa-download me-2"></i>Export CSV
                    </a>
                </div>

                <!-- Stats Cards -->
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="card bg-dark border-neon p-3">
                            <h6 class="text-neon mb-2">TOTAL REGISTRATIONS</h6>
                            <h2 class="text-white display-6 fw-bold"><?= $total_registrations ?></h2>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card bg-dark border-neon p-3">
                            <h6 class="text-neon mb-2">TOTAL REVENUE</h6>
                            <h2 class="text-white display-6 fw-bold"><?= number_format($total_revenue, 2) ?> MAD</h2>
                        </div>
                    </div>
                </div>

                <!-- Search and Filter -->
                <div class="card bg-dark border-secondary p-3 mb-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="searchInput" class="visually-hidden">Search registrations</label>
                            <input type="text" id="searchInput"
                                class="form-control bg-black text-white border-secondary"
                                placeholder="Search by name, email, or ticket code...">
                        </div>
                        <div class="col-md-3">
                            <label for="eventFilter" class="visually-hidden">Filter by event</label>
                            <select id="eventFilter" class="form-select bg-black text-white border-secondary">
                                <option value="">All Events</option>
                                <?php
                                $events = $pdo->query("SELECT DISTINCT id, title FROM events ORDER BY title")->fetchAll();
                                foreach ($events as $event):
                                    ?>
                                    <option value="<?= $event['id'] ?>"><?= htmlspecialchars($event['title']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button id="clearFilters" class="btn btn-outline-light w-100">
                                <i class="fas fa-times me-2"></i>Clear Filters
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Registrations Table -->
                <div class="card bg-dark border-secondary">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-dark table-hover mb-0" id="registrationsTable">
                                <thead>
                                    <tr>
                                        <th class="text-neon">ID</th>
                                        <th class="text-neon">Ticket Code</th>
                                        <th class="text-neon">Name</th>
                                        <th class="text-neon">Email</th>
                                        <th class="text-neon">Event</th>
                                        <th class="text-neon">Date</th>
                                        <th class="text-neon">Price</th>
                                        <th class="text-neon">Registered</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($registrations as $reg): ?>
                                        <tr data-event-id="<?= $reg['event_id'] ?>"
                                            data-search="<?= strtolower($reg['full_name'] . ' ' . $reg['email'] . ' ' . $reg['ticket_code']) ?>">
                                            <td>#<?= $reg['id'] ?></td>
                                            <td><code class="text-neon"><?= htmlspecialchars($reg['ticket_code']) ?></code>
                                            </td>
                                            <td><?= htmlspecialchars($reg['full_name']) ?></td>
                                            <td><?= htmlspecialchars($reg['email']) ?></td>
                                            <td><?= htmlspecialchars($reg['event_title']) ?></td>
                                            <td><?= date('M d, Y', strtotime($reg['event_date'])) ?></td>
                                            <td><?= $reg['price'] > 0 ? number_format($reg['price'], 2) . ' MAD' : 'FREE' ?>
                                            </td>
                                            <td><?= date('M d, Y H:i', strtotime($reg['registered_at'])) ?></td>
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

    <script>
        // Search functionality
        const searchInput = document.getElementById('searchInput');
        const eventFilter = document.getElementById('eventFilter');
        const table = document.getElementById('registrationsTable');
        const rows = table.querySelectorAll('tbody tr');

        function filterTable() {
            const searchTerm = searchInput.value.toLowerCase();
            const selectedEvent = eventFilter.value;

            rows.forEach(row => {
                const searchData = row.dataset.search;
                const eventId = row.dataset.eventId;

                const matchesSearch = searchData.includes(searchTerm);
                const matchesEvent = !selectedEvent || eventId === selectedEvent;

                row.style.display = matchesSearch && matchesEvent ? '' : 'none';
            });
        }

        searchInput.addEventListener('input', filterTable);
        eventFilter.addEventListener('change', filterTable);

        document.getElementById('clearFilters').addEventListener('click', () => {
            searchInput.value = '';
            eventFilter.value = '';
            filterTable();
        });
    </script>

</body>

</html>