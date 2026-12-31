<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}
require_once '../config/database.php';

// Handle CSV Export
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="registrations_' . date('Y-m-d') . '.csv"');

    $output = fopen('php://output', 'w');

    // CSV Headers
    fputcsv($output, ['ID', 'Full Name', 'Email', 'Event', 'Ticket Code', 'Registered At']);

    // Fetch Data
    $stmt = $pdo->query("
        SELECT r.id, r.full_name, r.email, e.title, r.ticket_code, r.registered_at
        FROM registrations r
        JOIN events e ON r.event_id = e.id
        ORDER BY r.registered_at DESC
    ");

    while ($row = $stmt->fetch()) {
        fputcsv($output, $row);
    }

    fclose($output);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <title>Export Reports | Admin</title>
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
                </div>
            </div>

            <div class="col-md-10">
                <h2 class="text-white font-display mb-4">EXPORT REPORTS</h2>

                <div class="card bg-dark border-neon p-4">
                    <h5 class="text-neon mb-4">DOWNLOAD DATA</h5>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="p-4 border border-secondary rounded">
                                <h6 class="text-white mb-3"><i class="fas fa-users text-neon me-2"></i> REGISTRATIONS
                                    DATA</h6>
                                <p class="text-white-50 small mb-3">Export all registration records with attendee
                                    details and ticket codes.</p>
                                <a href="export.php?export=csv" class="btn btn-neon fw-bold w-100">
                                    <i class="fas fa-file-csv me-2"></i> DOWNLOAD CSV
                                </a>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="p-4 border border-secondary rounded opacity-50">
                                <h6 class="text-white mb-3"><i class="fas fa-calendar text-purple me-2"></i> EVENTS DATA
                                </h6>
                                <p class="text-white-50 small mb-3">Export all events with dates, locations, and
                                    capacity info.</p>
                                <button class="btn btn-outline-secondary w-100" disabled>
                                    <i class="fas fa-lock me-2"></i> COMING SOON
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>