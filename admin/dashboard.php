<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}
require_once '../config/database.php';

// Fetch Quick Stats
$stats = [
    'events' => $pdo->query("SELECT COUNT(*) FROM events")->fetchColumn(),
    'registrations' => $pdo->query("SELECT COUNT(*) FROM registrations")->fetchColumn(),
    'categories' => $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn(),
    'revenue' => $pdo->query("SELECT SUM(price) FROM events e JOIN registrations r ON e.id = r.event_id")->fetchColumn() ?: 0
];
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | IT Hub Marocain</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.js" integrity="sha384-FcQlsUOd0TJjROrBxhJdUhXTUgNJQxTMcxZe6nHbaEfFL1zjQ+bq/uRoBQxb0KMo" crossorigin="anonymous"></script>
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
                        class="list-group-item list-group-item-action active bg-neon border-neon text-dark fw-bold">
                        <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                    </a>
                    <a href="events_manage.php"
                        class="list-group-item list-group-item-action bg-dark text-white border-secondary">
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

            <!-- Main Content -->
            <div class="col-md-10">
                <h2 class="text-white font-display mb-4">SYSTEM OVERVIEW</h2>

                <!-- Stats Cards -->
                <div class="row g-4 mb-5">
                    <div class="col-md-3">
                        <div class="card bg-dark border-neon p-3 h-100">
                            <h6 class="text-neon mb-2">TOTAL EVENTS</h6>
                            <h2 class="text-white display-5 fw-bold"><?= $stats['events'] ?></h2>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-dark border-neon p-3 h-100">
                            <h6 class="text-neon mb-2">REGISTRATIONS</h6>
                            <h2 class="text-white display-5 fw-bold"><?= $stats['registrations'] ?></h2>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-dark border-neon p-3 h-100">
                            <h6 class="text-neon mb-2">REVENUE (EST.)</h6>
                            <h2 class="text-white display-5 fw-bold"><?= number_format($stats['revenue'], 2) ?> MAD</h2>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-dark border-neon p-3 h-100">
                            <h6 class="text-neon mb-2">CATEGORIES</h6>
                            <h2 class="text-white display-5 fw-bold"><?= $stats['categories'] ?></h2>
                        </div>
                    </div>
                </div>

                <!-- Charts Section -->
                <div class="row g-4 mb-5">
                    <div class="col-md-8">
                        <div class="card bg-dark border-secondary p-4">
                            <h5 class="text-white mb-4">REGISTRATION TRENDS</h5>
                            <canvas id="registrationChart" height="80"></canvas>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-dark border-secondary p-4">
                            <h5 class="text-white mb-4">CATEGORY BREAKDOWN</h5>
                            <canvas id="categoryChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Recent Registrations -->
                <div class="card bg-dark border-secondary">
                    <div
                        class="card-header bg-transparent border-secondary d-flex justify-content-between align-items-center">
                        <h5 class="text-white mb-0">LATEST ACTIVITY</h5>
                        <div>
                            <a href="export.php" class="btn btn-sm btn-neon text-dark fw-bold me-2"><i
                                    class="fas fa-download me-1"></i> Export CSV</a>
                            <button id="refreshStats" class="btn btn-sm btn-outline-light"><i
                                    class="fas fa-sync-alt me-1"></i> Refresh</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-dark table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th class="text-neon">ID</th>
                                        <th class="text-neon">USER</th>
                                        <th class="text-neon">EVENT</th>
                                        <th class="text-neon">STATUS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // Fetch last 5 registrations
                                    $stmt = $pdo->query("
                                        SELECT r.*, e.title 
                                        FROM registrations r 
                                        JOIN events e ON r.event_id = e.id 
                                        ORDER BY r.registered_at DESC 
                                        LIMIT 5
                                    ");
                                    while ($row = $stmt->fetch()):
                                        ?>
                                        <tr>
                                            <td>#<?= $row['id'] ?></td>
                                            <td><?= htmlspecialchars($row['full_name']) ?></td>
                                            <td><?= htmlspecialchars($row['title']) ?></td>
                                            <td><span class="badge bg-success">CONFIRMED</span></td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        // Chart.js Configuration
        const chartColors = {
            orange: '#FF6A00',
            purple: '#B026FF',
            blue: '#00F0FF',
            green: '#39FF14',
            red: '#FF003C'
        };

        // Registration Trends Chart
        const regCtx = document.getElementById('registrationChart').getContext('2d');
        new Chart(regCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Registrations',
                    data: [12, 19, 15, 25, 22, 30],
                    borderColor: chartColors.orange,
                    backgroundColor: 'rgba(255, 106, 0, 0.1)',
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: chartColors.orange,
                    pointBorderColor: '#000',
                    pointBorderWidth: 2,
                    pointRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(255, 255, 255, 0.1)' },
                        ticks: { color: '#FFF' }
                    },
                    x: {
                        grid: { color: 'rgba(255, 255, 255, 0.1)' },
                        ticks: { color: '#FFF' }
                    }
                }
            }
        });

        // Category Breakdown Chart
        const catCtx = document.getElementById('categoryChart').getContext('2d');
        new Chart(catCtx, {
            type: 'doughnut',
            data: {
                labels: ['Cloud & DevOps', 'Cybersecurity', 'Web Dev', 'AI & ML', 'Data'],
                datasets: [{
                    data: [30, 25, 20, 15, 10],
                    backgroundColor: [
                        chartColors.blue,
                        chartColors.red,
                        chartColors.orange,
                        chartColors.purple,
                        chartColors.green
                    ],
                    borderWidth: 2,
                    borderColor: '#000'
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color: '#FFF', padding: 15 }
                    }
                }
            }
        });

        // Real-time Stats Refresh
        document.getElementById('refreshStats').addEventListener('click', function () {
            this.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Loading...';

            fetch('api/get_stats.php')
                .then(response => response.json())
                .then(data => {
                    // Update stats (would need to update DOM elements)
                    location.reload();
                })
                .catch(error => {
                    console.error('Error:', error);
                    this.innerHTML = '<i class="fas fa-sync-alt me-1"></i> Refresh';
                });
        });
    </script>
</body>

</html>