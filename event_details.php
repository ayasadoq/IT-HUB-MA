<?php
session_start();
require_once 'config/database.php';

$event_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Fetch event from database
$stmt = $pdo->prepare("
    SELECT e.*, c.name as category_name, c.color_hex,
           (SELECT COUNT(*) FROM registrations WHERE event_id = e.id) as registered_count
    FROM events e
    LEFT JOIN categories c ON e.category_id = c.id
    WHERE e.id = ?
");
$stmt->execute([$event_id]);
$event = $stmt->fetch();

if (!$event) {
    header("Location: events.php");
    exit;
}

// Check if user has favorited this event
$is_favorite = false;
if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in']) {
    $stmt = $pdo->prepare("SELECT id FROM user_favorites WHERE user_id = ? AND event_id = ?");
    $stmt->execute([$_SESSION['user_id'], $event_id]);
    $is_favorite = $stmt->fetch() ? true : false;
}

$pageTitle = htmlspecialchars($event['title']) . " | IT Hub Marocain";
include 'includes/header.php';
?>

<div class="container py-5 mt-5">
    <div class="row">
        <!-- Event Info -->
        <div class="col-lg-8">
            <div class="mb-5 position-relative">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <span class="badge" style="background-color: <?= $event['color_hex'] ?>;">
                            <?= htmlspecialchars($event['category_name']) ?>
                        </span>
                        <span class="text-neon font-monospace ms-2">ID:
                            #<?= str_pad($event_id, 4, '0', STR_PAD_LEFT) ?></span>
                    </div>

                    <?php if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in']): ?>
                        <!-- Add to Favorites Button -->
                        <button id="favoriteBtn" class="btn btn-outline-light border-neon" data-event-id="<?= $event_id ?>"
                            data-is-favorite="<?= $is_favorite ? '1' : '0' ?>">
                            <i class="<?= $is_favorite ? 'fas' : 'far' ?> fa-heart text-danger me-2"></i>
                            <span
                                id="favoriteBtnText"><?= $is_favorite ? 'Remove from Favorites' : 'Add to Favorites' ?></span>
                        </button>
                    <?php endif; ?>
                </div>

                <h1 class="display-3 fw-bold text-white mb-4"><?= htmlspecialchars($event['title']) ?></h1>

                <div class="row mb-5 text-white-50 font-monospace">
                    <div class="col-md-4 mb-3">
                        <i class="far fa-calendar-alt text-neon me-2"></i>
                        <?= date('d M Y, H:i', strtotime($event['event_date'])) ?>
                    </div>
                    <div class="col-md-4 mb-3">
                        <i class="fas fa-map-marker-alt text-neon me-2"></i>
                        <?= htmlspecialchars($event['location']) ?>
                    </div>
                    <div class="col-md-4 mb-3">
                        <i class="fas fa-users text-neon me-2"></i>
                        <?= $event['registered_count'] ?> / <?= $event['max_capacity'] ?> Slots
                    </div>
                </div>
            </div>

            <!-- Countdown Timer -->
            <?php if (strtotime($event['event_date']) > time()): ?>
                <div class="card bg-dark border-purple p-4 mb-4">
                    <h5 class="text-purple mb-3"><i class="fas fa-clock me-2"></i> EVENT STARTS IN</h5>
                    <div id="event-countdown" data-event-date="<?= $event['event_date'] ?>"></div>
                </div>
            <?php endif; ?>

            <div class="p-4 border-neon bg-glass mb-5">
                <h3 class="text-white mb-3">ABOUT THE EVENT</h3>
                <p class="text-light lead"><?= nl2br(htmlspecialchars($event['description'])) ?></p>
            </div>
        </div>

        <!-- Registration Sidebar -->
        <div class="col-lg-4">
            <div class="card bg-dark border-neon sticky-top" style="top: 100px;">
                <div class="card-header bg-transparent border-bottom border-secondary text-center py-3">
                    <h4 class="text-white mb-0">SECURE YOUR SPOT</h4>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <?php if ($event['price'] > 0): ?>
                            <span class="display-4 fw-bold text-white"><?= number_format($event['price'], 2) ?> MAD</span>
                        <?php else: ?>
                            <span class="display-4 fw-bold text-neon">FREE</span>
                        <?php endif; ?>
                    </div>

                    <!-- Seat Availability -->
                    <div class="mb-4">
                        <div class="d-flex justify-content-between text-white-50 small mb-2">
                            <span>AVAILABILITY</span>
                            <span><?= $event['registered_count'] ?> / <?= $event['max_capacity'] ?> REGISTERED</span>
                        </div>
                        <div class="progress" style="height: 8px; background: rgba(255,255,255,0.1);">
                            <?php $percentage = ($event['registered_count'] / $event['max_capacity']) * 100; ?>
                            <div class="progress-bar" role="progressbar"
                                style="width: <?= $percentage ?>%; background: linear-gradient(90deg, <?= $percentage > 80 ? '#FF003C' : '#FF6A00' ?>, <?= $percentage > 80 ? '#FF6A00' : '#B026FF' ?>);"
                                aria-valuenow="<?= $percentage ?>" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <small class="text-<?= $percentage > 80 ? 'danger' : 'neon' ?> mt-1 d-block">
                            <?= $percentage > 80 ? '⚠️ FILLING FAST!' : '✓ Spots Available' ?>
                        </small>
                    </div>

                    <form action="api/register_event.php" method="POST" id="registrationForm">
<?= csrf_field() ?>
                        <input type="hidden" name="event_id" value="<?= $event_id ?>">
                        <div class="mb-3">
                            <label for="field-full-name" class="form-label text-neon small">FULL NAME</label>
                            <input id="field-full-name" type="text" class="form-control bg-transparent text-white border-secondary rounded-0"
                                name="full_name" required>
                        </div>
                        <div class="mb-3">
                            <label for="field-email" class="form-label text-neon small">EMAIL</label>
                            <input id="field-email" type="email"
                                class="form-control bg-transparent text-white border-secondary rounded-0" name="email"
                                required>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-neon fw-bold py-3 text-uppercase">
                                <i class="fas fa-ticket-alt me-2"></i> Register Now
                            </button>
                        </div>
                    </form>
                </div>
                <div class="card-footer bg-transparent text-center">
                    <small class="text-muted">Instant Confirmation. Secure Transaction.</small>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="assets/js/countdown.js"></script>
<script>
    // Only use GSAP if it's loaded
    if (typeof gsap !== 'undefined') {
        gsap.from(".col-lg-8", { opacity: 0, x: -50, duration: 1, ease: "power2.out" });
        gsap.from(".col-lg-4", { opacity: 0, x: 50, duration: 1, ease: "power2.out", delay: 0.3 });
    }

    // Favorites functionality
    const favoriteBtn = document.getElementById('favoriteBtn');
    if (favoriteBtn) {
        favoriteBtn.addEventListener('click', function () {
            const eventId = this.dataset.eventId;
            const isFavorite = this.dataset.isFavorite === '1';
            const action = isFavorite ? 'remove' : 'add';

            console.log('Favorites button clicked:', { eventId, isFavorite, action });

            // Send AJAX request
            fetch('api/toggle_favorite.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': '<?= $_SESSION['csrf_token'] ?>',
                },
                body: JSON.stringify({
                    event_id: eventId,
                    action: action
                })
            })
                .then(response => {
                    console.log('Response status:', response.status);
                    return response.json();
                })
                .then(data => {
                    console.log('Response data:', data);

                    if (data.success) {
                        // Toggle button state
                        const icon = this.querySelector('i');
                        const text = document.getElementById('favoriteBtnText');

                        if (isFavorite) {
                            icon.classList.remove('fas');
                            icon.classList.add('far');
                            text.textContent = 'Add to Favorites';
                            this.dataset.isFavorite = '0';
                        } else {
                            icon.classList.remove('far');
                            icon.classList.add('fas');
                            text.textContent = 'Remove from Favorites';
                            this.dataset.isFavorite = '1';
                        }

                        // Show success animation (only if GSAP is loaded)
                        if (typeof gsap !== 'undefined') {
                            gsap.fromTo(this,
                                { scale: 1 },
                                { scale: 1.1, duration: 0.2, yoyo: true, repeat: 1 }
                            );
                        }

                        // Show success message
                        const msg = document.createElement('div');
                        msg.className = 'alert alert-success position-fixed top-0 start-50 translate-middle-x mt-5';
                        msg.style.zIndex = '9999';
                        msg.innerHTML = `<i class="fas fa-check-circle me-2"></i>${data.message}. <a href="auth/dashboard.php" class="alert-link">View Dashboard</a>`;
                        document.body.appendChild(msg);
                        setTimeout(() => msg.remove(), 3000);

                        console.log('Favorites updated successfully!');
                    } else {
                        console.error('API returned error:', data.message);
                        alert(data.message || 'An error occurred');
                    }
                })
                .catch(error => {
                    console.error('Fetch error:', error);
                    alert('Failed to update favorites. Check console for details.');
                });
        });
    } else {
        console.log('Favorite button not found on page');
    }
</script>

<?php include 'includes/footer.php'; ?>