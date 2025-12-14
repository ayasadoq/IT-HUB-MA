<?php
session_start();
require_once 'config/database.php';
$pageTitle = "IT Hub Marocain | Maximalist Tech Events";

// Get statistics
$stmt = $pdo->query("SELECT COUNT(*) as total FROM events");
$total_events = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM categories");
$total_categories = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM registrations");
$total_registrations = $stmt->fetch()['total'];

// Get featured/upcoming events (next 6 events)
$stmt = $pdo->query("
    SELECT e.*, c.name as category_name, c.color_hex 
    FROM events e 
    LEFT JOIN categories c ON e.category_id = c.id 
    WHERE e.event_date >= NOW() 
    ORDER BY e.event_date ASC 
    LIMIT 6
");
$featured_events = $stmt->fetchAll();

// Get all categories for showcase
$stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
$categories = $stmt->fetchAll();

include 'includes/header.php';
?>

<style>
    .hero-section {
        background: linear-gradient(135deg, rgba(5, 5, 5, 0.75), rgba(20, 20, 20, 0.7)),
            url('https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=1920') center/cover;
    }

    .stats-card {
        background: linear-gradient(135deg, rgba(255, 106, 0, 0.1), rgba(176, 38, 255, 0.1));
        border: 1px solid rgba(255, 106, 0, 0.3);
        backdrop-filter: blur(10px);
        transition: all 0.3s ease;
    }

    .stats-card:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 20px 40px rgba(255, 106, 0, 0.4);
    }

    .asymmetric-card {
        position: relative;
        overflow: hidden;
        background: rgba(20, 20, 20, 0.9);
        border: 1px solid rgba(255, 106, 0, 0.2);
        transition: all 0.4s ease;
    }

    .asymmetric-card::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: linear-gradient(45deg, transparent, rgba(176, 38, 255, 0.1), transparent);
        transform: rotate(45deg);
        transition: all 0.6s ease;
    }

    .asymmetric-card:hover::before {
        animation: shimmer 1.5s infinite;
    }

    .asymmetric-card:hover {
        transform: translateY(-5px);
        border-color: var(--neon-purple);
        box-shadow: 0 15px 35px rgba(176, 38, 255, 0.3);
    }

    @keyframes shimmer {
        0% {
            transform: translateX(-100%) rotate(45deg);
        }

        100% {
            transform: translateX(100%) rotate(45deg);
        }
    }

    .category-badge {
        display: inline-block;
        padding: 8px 20px;
        border-radius: 25px;
        font-weight: bold;
        font-size: 0.85rem;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .category-badge:hover {
        transform: scale(1.1);
        box-shadow: 0 5px 20px currentColor;
    }

    .price-tag {
        background: linear-gradient(90deg, #FF6A00, #B026FF);
        padding: 5px 15px;
        border-radius: 20px;
        font-weight: bold;
    }
</style>

<main class="overflow-hidden">
    <!-- Hero Section -->
    <section class="hero-section position-relative vh-100 d-flex align-items-center justify-content-center">
        <!-- Background Elements -->
        <div class="tech-grid"></div>
        <div class="hero-glow position-absolute"></div>

        <div class="container text-center position-relative z-2">
            <div class="glitch-wrapper mb-4">
                <h1 class="display-1 fw-bold text-white glitch-text" data-text="IT HUB MAROCAIN" data-i18n="hero_title">
                    IT HUB MAROCAIN</h1>
            </div>
            <p class="lead text-light mb-5 font-monospace" data-i18n="hero_subtitle">The Future of Tech in Morocco.
                <span class="text-neon">Live Now.</span>
            </p>

            <div class="d-flex gap-3 justify-content-center">
                <a href="events.php" class="btn btn-neon btn-lg text-uppercase fw-bold px-5 py-3"
                    data-i18n="hero_cta">Explore Events</a>
                <a href="about.php" class="btn btn-outline-light btn-lg text-uppercase fw-bold px-5 py-3 border-purple">
                    Learn More</a>
            </div>
        </div>

        <!-- Decorative Tech Elements -->
        <div class="tech-circle-1 position-absolute top-50 start-0 translate-middle-y"></div>
        <div class="tech-lines position-absolute bottom-0 w-100"></div>
    </section>

    <!-- Statistics Section -->
    <section class="py-5 bg-black">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="stats-card p-5 rounded text-center">
                        <i class="fas fa-calendar-alt fa-4x text-neon mb-3"></i>
                        <h2 class="display-3 text-white fw-bold mb-0"><?= $total_events ?></h2>
                        <p class="text-white-50 text-uppercase font-monospace">Tech Events</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stats-card p-5 rounded text-center">
                        <i class="fas fa-users fa-4x text-purple mb-3"></i>
                        <h2 class="display-3 text-white fw-bold mb-0"><?= $total_registrations ?>+</h2>
                        <p class="text-white-50 text-uppercase font-monospace">Attendees</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stats-card p-5 rounded text-center">
                        <i class="fas fa-layer-group fa-4x text-neon mb-3"></i>
                        <h2 class="display-3 text-white fw-bold mb-0"><?= $total_categories ?></h2>
                        <p class="text-white-50 text-uppercase font-monospace">Categories</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Events Section with Asymmetric Layout -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-4 font-display text-white mb-3">
                    <span class="text-neon">UPCOMING</span> EVENTS
                </h2>
                <p class="text-white-50 lead">Don't miss out on these amazing tech experiences</p>
            </div>

            <?php if (!empty($featured_events)): ?>
                <div class="row g-4">
                    <?php foreach ($featured_events as $index => $event): ?>
                        <?php
                        $event_date = new DateTime($event['event_date']);
                        // Asymmetric sizing pattern
                        $col_class = ($index % 5 == 0) ? 'col-md-8' : (($index % 3 == 0) ? 'col-md-7' : 'col-md-4');
                        ?>
                        <div class="<?= $col_class ?>">
                            <div class="asymmetric-card p-4 rounded h-100">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <span class="badge" style="background-color: <?= $event['color_hex'] ?>;">
                                        <?= htmlspecialchars($event['category_name']) ?>
                                    </span>
                                    <?php if ($event['price'] > 0): ?>
                                        <span class="price-tag"><?= number_format($event['price'], 2) ?> MAD</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">FREE</span>
                                    <?php endif; ?>
                                </div>

                                <h4 class="text-white mb-3"><?= htmlspecialchars($event['title']) ?></h4>

                                <p class="text-white-50 small mb-3">
                                    <?= substr(htmlspecialchars($event['description']), 0, 120) ?>...
                                </p>

                                <div class="text-white-50 small mb-4">
                                    <div class="mb-2">
                                        <i class="fas fa-calendar text-neon me-2"></i>
                                        <?= $event_date->format('F j, Y - g:i A') ?>
                                    </div>
                                    <div class="mb-2">
                                        <i class="fas fa-map-marker-alt text-neon me-2"></i>
                                        <?= htmlspecialchars($event['location']) ?>
                                    </div>
                                    <div>
                                        <i class="fas fa-users text-neon me-2"></i>
                                        <?= $event['max_capacity'] ?> seats available
                                    </div>
                                </div>

                                <a href="event_details.php?id=<?= $event['id'] ?>"
                                    class="btn btn-outline-light border-neon w-100">
                                    <i class="fas fa-arrow-right me-2"></i>View Details
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="text-center mt-5">
                    <a href="events.php" class="btn btn-neon btn-lg px-5 py-3">
                        <i class="fas fa-th me-2"></i>VIEW ALL EVENTS
                    </a>
                </div>
            <?php else: ?>
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle me-2"></i>
                    No upcoming events at the moment. Check back soon!
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Categories Showcase -->
    <section class="py-5 bg-black">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-4 font-display text-white mb-3">
                    EXPLORE BY <span class="text-purple">CATEGORY</span>
                </h2>
                <p class="text-white-50 lead">Find events that match your interests</p>
            </div>

            <div class="d-flex flex-wrap justify-content-center gap-3">
                <?php foreach ($categories as $category): ?>
                    <a href="events.php?category=<?= $category['id'] ?>" class="category-badge text-decoration-none"
                        style="background-color: <?= $category['color_hex'] ?>; color: #000;">
                        <i class="fas fa-tag me-2"></i><?= htmlspecialchars($category['name']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-5 position-relative">
        <div class="container text-center">
            <div class="p-5 rounded"
                style="background: linear-gradient(135deg, rgba(255, 106, 0, 0.2), rgba(176, 38, 255, 0.2)); border: 2px solid rgba(255, 106, 0, 0.5);">
                <h2 class="display-4 font-display text-white mb-4">
                    READY TO <span class="text-neon">LEVEL UP</span>?
                </h2>
                <p class="lead text-white-50 mb-4">
                    Join thousands of tech enthusiasts and professionals at Morocco's premier IT events
                </p>
                <div class="d-flex gap-3 justify-content-center">
                    <?php if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in']): ?>
                        <a href="auth/dashboard.php" class="btn btn-neon btn-lg px-5 py-3">
                            <i class="fas fa-tachometer-alt me-2"></i>MY DASHBOARD
                        </a>
                    <?php else: ?>
                        <a href="auth/register.php" class="btn btn-neon btn-lg px-5 py-3">
                            <i class="fas fa-user-plus me-2"></i>CREATE ACCOUNT
                        </a>
                        <a href="auth/login.php" class="btn btn-outline-light btn-lg px-5 py-3 border-purple">
                            <i class="fas fa-sign-in-alt me-2"></i>LOGIN
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>