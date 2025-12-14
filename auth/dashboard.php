<?php
session_start();
require_once '../config/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_logged_in']) || !$_SESSION['user_logged_in']) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

// Get user's registered events
$stmt = $pdo->prepare("
    SELECT e.*, r.ticket_code, r.registered_at, c.name as category_name, c.color_hex
    FROM registrations r
    JOIN events e ON r.event_id = e.id
    LEFT JOIN categories c ON e.category_id = c.id
    WHERE r.user_id = ?
    ORDER BY e.event_date ASC
");
$stmt->execute([$user_id]);
$registered_events = $stmt->fetchAll();

// Get user's favorite events
$stmt = $pdo->prepare("
    SELECT e.*, c.name as category_name, c.color_hex
    FROM user_favorites uf
    JOIN events e ON uf.event_id = e.id
    LEFT JOIN categories c ON e.category_id = c.id
    WHERE uf.user_id = ?
    ORDER BY e.event_date ASC
");
$stmt->execute([$user_id]);
$favorite_events = $stmt->fetchAll();

// Calculate statistics
$total_registrations = count($registered_events);
$upcoming_events = array_filter($registered_events, function ($event) {
    return strtotime($event['event_date']) > time();
});
$upcoming_count = count($upcoming_events);

$pageTitle = "Dashboard | IT Hub Marocain";
include '../includes/header.php';
?>

<style>
    .stat-card {
        background: linear-gradient(135deg, rgba(255, 106, 0, 0.1), rgba(176, 38, 255, 0.1));
        border: 1px solid rgba(255, 106, 0, 0.3);
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(255, 106, 0, 0.3);
    }

    .event-card {
        background: rgba(20, 20, 20, 0.9);
        border: 1px solid rgba(255, 106, 0, 0.2);
        transition: all 0.3s ease;
    }

    .event-card:hover {
        border-color: var(--neon-purple);
        transform: translateX(5px);
    }

    .ticket-badge {
        background: linear-gradient(90deg, #FF6A00, #B026FF);
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: bold;
    }
</style>

<main class="container my-5">
    <!-- Welcome Section -->
    <div class="mb-5">
        <h1 class="display-4 font-display text-white mb-2">
            WELCOME BACK, <span class="text-neon"><?= htmlspecialchars($user_name) ?></span>
        </h1>
        <p class="text-white-50">Manage your events, tickets, and favorites</p>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="stat-card p-4 rounded">
                <div class="d-flex align-items-center">
                    <i class="fas fa-ticket-alt fa-3x text-neon me-3"></i>
                    <div>
                        <h2 class="display-4 text-white mb-0"><?= $total_registrations ?></h2>
                        <p class="text-white-50 mb-0 small">Total Registrations</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card p-4 rounded">
                <div class="d-flex align-items-center">
                    <i class="fas fa-calendar-check fa-3x text-purple me-3"></i>
                    <div>
                        <h2 class="display-4 text-white mb-0"><?= $upcoming_count ?></h2>
                        <p class="text-white-50 mb-0 small">Upcoming Events</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card p-4 rounded">
                <div class="d-flex align-items-center">
                    <i class="fas fa-heart fa-3x text-danger me-3"></i>
                    <div>
                        <h2 class="display-4 text-white mb-0"><?= count($favorite_events) ?></h2>
                        <p class="text-white-50 mb-0 small">Favorite Events</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row g-3 mb-5">
        <div class="col-md-4">
            <a href="../events.php" class="btn btn-neon w-100 py-3">
                <i class="fas fa-search me-2"></i>Browse Events
            </a>
        </div>
        <div class="col-md-4">
            <a href="profile.php" class="btn btn-outline-light w-100 py-3 border-neon">
                <i class="fas fa-user me-2"></i>My Profile
            </a>
        </div>
        <div class="col-md-4">
            <a href="../ticket.php" class="btn btn-outline-light w-100 py-3 border-purple">
                <i class="fas fa-qrcode me-2"></i>View Ticket
            </a>
        </div>
    </div>

    <!-- Registered Events Section -->
    <section class="mb-5">
        <h2 class="font-display text-white mb-4">
            <i class="fas fa-ticket-alt text-neon me-2"></i>MY REGISTERED EVENTS
        </h2>

        <?php if (empty($registered_events)): ?>
            <div class="alert alert-info bg-transparent border-info">
                <i class="fas fa-info-circle me-2"></i>
                You haven't registered for any events yet. <a href="../events.php" class="text-neon">Browse events</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($registered_events as $event): ?>
                    <?php
                    $is_past = strtotime($event['event_date']) < time();
                    $event_date = new DateTime($event['event_date']);
                    ?>
                    <div class="col-md-6">
                        <div class="event-card p-4 rounded <?= $is_past ? 'opacity-50' : '' ?>">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <span class="badge" style="background-color: <?= $event['color_hex'] ?>;">
                                        <?= htmlspecialchars($event['category_name']) ?>
                                    </span>
                                    <?php if ($is_past): ?>
                                        <span class="badge bg-secondary ms-2">PAST EVENT</span>
                                    <?php endif; ?>
                                </div>
                                <span class="ticket-badge">
                                    <i class="fas fa-ticket-alt me-1"></i><?= htmlspecialchars($event['ticket_code']) ?>
                                </span>
                            </div>

                            <h4 class="text-white mb-2"><?= htmlspecialchars($event['title']) ?></h4>

                            <div class="text-white-50 small mb-3">
                                <div class="mb-1">
                                    <i class="fas fa-calendar text-neon me-2"></i>
                                    <?= $event_date->format('F j, Y - g:i A') ?>
                                </div>
                                <div class="mb-1">
                                    <i class="fas fa-map-marker-alt text-neon me-2"></i>
                                    <?= htmlspecialchars($event['location']) ?>
                                </div>
                                <div>
                                    <i class="fas fa-clock text-neon me-2"></i>
                                    Registered: <?= date('M j, Y', strtotime($event['registered_at'])) ?>
                                </div>
                            </div>

                            <div class="d-flex gap-2">
                                <a href="../event_details.php?id=<?= $event['id'] ?>"
                                    class="btn btn-sm btn-outline-light border-neon flex-grow-1">
                                    <i class="fas fa-info-circle me-1"></i>Details
                                </a>
                                <a href="../ticket.php?code=<?= $event['ticket_code'] ?>" class="btn btn-sm btn-neon">
                                    <i class="fas fa-qrcode me-1"></i>Ticket
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <!-- Favorite Events Section -->
    <section class="mb-5">
        <h2 class="font-display text-white mb-4">
            <i class="fas fa-heart text-danger me-2"></i>MY FAVORITE EVENTS
        </h2>

        <?php if (empty($favorite_events)): ?>
            <div class="alert alert-info bg-transparent border-info">
                <i class="fas fa-info-circle me-2"></i>
                You haven't added any favorites yet. <a href="../events.php" class="text-neon">Explore events</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($favorite_events as $event): ?>
                    <?php
                    $event_date = new DateTime($event['event_date']);
                    $is_upcoming = strtotime($event['event_date']) > time();
                    ?>
                    <div class="col-md-4">
                        <div class="event-card p-3 rounded h-100">
                            <span class="badge mb-2" style="background-color: <?= $event['color_hex'] ?>;">
                                <?= htmlspecialchars($event['category_name']) ?>
                            </span>

                            <h5 class="text-white mb-2"><?= htmlspecialchars($event['title']) ?></h5>

                            <div class="text-white-50 small mb-3">
                                <div class="mb-1">
                                    <i class="fas fa-calendar text-neon me-2"></i>
                                    <?= $event_date->format('M j, Y') ?>
                                </div>
                                <div>
                                    <i class="fas fa-map-marker-alt text-neon me-2"></i>
                                    <?= htmlspecialchars($event['location']) ?>
                                </div>
                            </div>

                            <a href="../event_details.php?id=<?= $event['id'] ?>"
                                class="btn btn-sm btn-outline-light border-purple w-100">
                                View Details
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</main>

<?php include '../includes/footer.php'; ?>