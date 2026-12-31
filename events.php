<?php
require_once 'config/database.php';
$pageTitle = "Events List | IT Hub Marocain";
include 'includes/header.php';

$stmt = $pdo->query("SELECT * FROM categories");
$categories = $stmt->fetchAll();

$stmt = $pdo->query("
    SELECT e.*, c.name as category_name, c.color_hex
    FROM events e
    LEFT JOIN categories c ON e.category_id = c.id
    ORDER BY event_date ASC
");
$events = $stmt->fetchAll();
$selectedCategory = isset($_GET['category']) ? (int) $_GET['category'] : 0;
if ($selectedCategory > 0 && !in_array($selectedCategory, array_map('intval', array_column($categories, 'id')), true)) {
    $selectedCategory = 0;
}
?>

<div class="container py-5 mt-5">
    <div class="d-flex justify-content-between align-items-end mb-5">
        <div>
            <h1 class="display-4 fw-bold text-white glitch-text" data-text="UPCOMING EVENTS">UPCOMING EVENTS</h1>
            <p class="text-neon font-monospace">Join the tech revolution.</p>
        </div>
    </div>

    <!-- Advanced Search & Filters -->
    <div class="card bg-dark border-secondary p-4 mb-5">
        <div class="row g-3">
            <div class="col-md-3">
                <label for="searchQuery" class="text-neon small">SEARCH</label>
                <input type="text" id="searchQuery" class="form-control bg-black text-white border-secondary"
                    placeholder="Event name...">
            </div>
            <div class="col-md-2">
                <label for="dateFrom" class="text-neon small">DATE FROM</label>
                <input type="date" id="dateFrom" class="form-control bg-black text-white border-secondary">
            </div>
            <div class="col-md-2">
                <label for="dateTo" class="text-neon small">DATE TO</label>
                <input type="date" id="dateTo" class="form-control bg-black text-white border-secondary">
            </div>
            <div class="col-md-2">
                <label for="maxPrice" class="text-neon small">MAX PRICE</label>
                <input type="number" id="maxPrice" class="form-control bg-black text-white border-secondary"
                    placeholder="$">
            </div>
            <div class="col-md-2">
                <label for="sortBy" class="text-neon small">SORT BY</label>
                <select id="sortBy" class="form-select bg-black text-white border-secondary">
                    <option value="date">Date</option>
                    <option value="price_asc">Price (Low-High)</option>
                    <option value="price_desc">Price (High-Low)</option>
                    <option value="popularity">Popularity</option>
                </select>
            </div>
            <div class="col-md-1 d-flex align-items-end">
                <button id="applyFilters" class="btn btn-neon fw-bold w-100"><i class="fas fa-filter"></i></button>
            </div>
        </div>
    </div>

    <!-- Category Filter Pills -->
    <div class="mb-4">
        <button class="btn btn-sm btn-outline-light border-neon me-2 mb-2 category-filter <?= $selectedCategory === 0 ? 'active' : '' ?>"
            data-category="all">All</button>
        <?php foreach ($categories as $cat): ?>
            <button class="btn btn-sm btn-outline-light border-neon me-2 mb-2 category-filter <?= $selectedCategory === (int) $cat['id'] ? 'active' : '' ?>"
                data-category="<?= $cat['id'] ?>" style="border-color: <?= $cat['color_hex'] ?>;">
                <?= htmlspecialchars($cat['name']) ?>
            </button>
        <?php endforeach; ?>
    </div>

    <!-- Events Grid -->
    <div class="row g-4">
        <?php if (empty($events)): ?>
            <!-- Placeholder for Empty State / Design Preview -->
            <?php for ($i = 1; $i <= 3; $i++): ?>
                <div class="col-md-4 event-card-wrapper">
                    <div class="card bg-transparent border-neon h-100 p-3 position-relative overflow-hidden group">
                        <!-- Hover Glow Effect -->
                        <div class="position-absolute top-0 start-0 w-100 h-100 bg-neon opacity-10 d-none d-hover-block"></div>

                        <div class="card-body position-relative z-1">
                            <div class="badge bg-transparent border border-white text-white mb-3">
                                <i class="fas fa-circle text-neon me-1 small"></i> CATEGORY_PLACEHOLDER
                            </div>
                            <h3 class="card-title font-display text-white mb-3">NEON TECH SUMMIT 202<?= $i ?></h3>
                            <div class="d-flex align-items-center text-white-50 mb-4">
                                <i class="far fa-calendar-alt me-2 text-neon"></i> Dec 2<?= $i ?>, 2025
                                <i class="fas fa-map-marker-alt ms-3 me-2 text-neon"></i> Casablanca
                            </div>
                            <p class="card-text text-light small">
                                Experience the future of code, AI, and design in this immersive tech gathering.
                            </p>
                        </div>
                        <div class="card-footer bg-transparent border-0 d-flex justify-content-between align-items-center">
                            <span class="text-neon fw-bold font-monospace">$150.00</span>
                            <a href="event_details.php?id=<?= $i ?>" class="btn btn-sm btn-neon text-dark fw-bold">DETAILS
                                &rarr;</a>
                        </div>
                    </div>
                </div>
            <?php endfor; ?>
        <?php else: ?>
            <?php foreach ($events as $event): ?>
                <div class="col-md-4 event-card-wrapper" data-category="<?= $event['category_id'] ?>"
                    data-price="<?= $event['price'] ?>" data-date="<?= $event['event_date'] ?>"
                    data-title="<?= htmlspecialchars(strtolower($event['title']), ENT_QUOTES, 'UTF-8') ?>">
                    <div class="card bg-transparent border-neon h-100 p-3 position-relative overflow-hidden">
                        <div class="card-body position-relative z-1">
                            <div class="badge bg-transparent border border-white text-white mb-3"
                                style="color: <?= $event['color_hex'] ?> !important; border-color: <?= $event['color_hex'] ?> !important;">
                                <?= htmlspecialchars($event['category_name']) ?>
                            </div>
                            <h3 class="card-title font-display text-white mb-3"><?= htmlspecialchars($event['title']) ?></h3>
                            <div class="d-flex align-items-center text-white-50 mb-4">
                                <i class="far fa-calendar-alt me-2 text-neon"></i>
                                <?= date('M d, Y', strtotime($event['event_date'])) ?>
                                <i class="fas fa-map-marker-alt ms-3 me-2 text-neon"></i>
                                <?= htmlspecialchars($event['location']) ?>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-neon fw-bold">
                                    <?php if ($event['price'] > 0): ?>
                                        <?= number_format($event['price'], 2) ?> MAD
                                    <?php else: ?>
                                        FREE
                                    <?php endif; ?>
                                </span>
                                <a href="event_details.php?id=<?= $event['id'] ?>"
                                    class="btn btn-sm btn-neon text-dark fw-bold">DETAILS &rarr;</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<script>
    // Staggered Animation for Cards
    document.addEventListener('DOMContentLoaded', () => {
        gsap.from(".event-card-wrapper", {
            duration: 0.8,
            y: 50,
            opacity: 0,
            stagger: 0.2,
            ease: "power3.out",
            scrollTrigger: {
                trigger: ".row",
                start: "top 80%"
            }
        });
    });

    // Filter and Search Function
    function applyFilters() {
        const query = document.getElementById('searchQuery').value.toLowerCase();
        const dateFrom = document.getElementById('dateFrom').value;
        const dateTo = document.getElementById('dateTo').value;
        const maxPrice = document.getElementById('maxPrice').value;
        const sortBy = document.getElementById('sortBy').value;
        
        const cards = Array.from(document.querySelectorAll('.event-card-wrapper'));
        let visibleCards = [];

        cards.forEach(card => {
            const title = card.dataset.title;
            const price = parseFloat(card.dataset.price);
            const date = card.dataset.date;
            const category = card.dataset.category;
            
            let show = true;

            // Search filter
            if (query && !title.includes(query)) {
                show = false;
            }

            // Date from filter
            if (dateFrom && date < dateFrom) {
                show = false;
            }

            // Date to filter
            if (dateTo && date > dateTo) {
                show = false;
            }

            // Price filter
            if (maxPrice && price > parseFloat(maxPrice)) {
                show = false;
            }

            // Category filter (check active category button)
            const activeCategory = document.querySelector('.category-filter.active');
            if (activeCategory && activeCategory.dataset.category !== 'all') {
                if (category !== activeCategory.dataset.category) {
                    show = false;
                }
            }

            if (show) {
                card.style.display = 'block';
                visibleCards.push(card);
            } else {
                card.style.display = 'none';
            }
        });

        // Sorting
        if (sortBy && visibleCards.length > 0) {
            const container = visibleCards[0].parentElement;
            
            visibleCards.sort((a, b) => {
                switch(sortBy) {
                    case 'date':
                        return new Date(a.dataset.date) - new Date(b.dataset.date);
                    case 'price_asc':
                        return parseFloat(a.dataset.price) - parseFloat(b.dataset.price);
                    case 'price_desc':
                        return parseFloat(b.dataset.price) - parseFloat(a.dataset.price);
                    default:
                        return 0;
                }
            });

            visibleCards.forEach(card => container.appendChild(card));
        }

        // Show message if no results
        const noResults = document.getElementById('noResults');
        if (visibleCards.length === 0) {
            if (!noResults) {
                const msg = document.createElement('div');
                msg.id = 'noResults';
                msg.className = 'col-12 text-center py-5';
                msg.innerHTML = '<p class="text-white-50 lead">No events found matching your criteria.</p>';
                document.querySelector('.row.g-4').appendChild(msg);
            }
        } else if (noResults) {
            noResults.remove();
        }
    }

    // Apply filters button
    document.getElementById('applyFilters').addEventListener('click', applyFilters);

    // Real-time search
    document.getElementById('searchQuery').addEventListener('input', applyFilters);

    // Category Filter
    document.querySelectorAll('.category-filter').forEach(btn => {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.category-filter').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            applyFilters();
        });
    });

    // Load saved filters
    const savedFilters = localStorage.getItem('eventFilters');
    if (savedFilters) {
        const filters = JSON.parse(savedFilters);
        if (filters.query) document.getElementById('searchQuery').value = filters.query;
        if (filters.dateFrom) document.getElementById('dateFrom').value = filters.dateFrom;
        if (filters.dateTo) document.getElementById('dateTo').value = filters.dateTo;
        if (filters.maxPrice) document.getElementById('maxPrice').value = filters.maxPrice;
        if (filters.sortBy) document.getElementById('sortBy').value = filters.sortBy;
    }
    applyFilters();
</script>

<?php include 'includes/footer.php'; ?>