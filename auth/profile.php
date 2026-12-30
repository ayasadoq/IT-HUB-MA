<?php
session_start();
if (!isset($_SESSION['user_logged_in'])) {
    header("Location: login.php");
    exit;
}
require_once '../config/database.php';

$user_id = $_SESSION['user_id'];

// Fetch user's registrations
$stmt = $pdo->prepare("
    SELECT r.*, e.title, e.event_date, e.location 
    FROM registrations r 
    JOIN events e ON r.event_id = e.id 
    WHERE r.email = (SELECT email FROM users_public WHERE id = ?)
    ORDER BY r.registered_at DESC
");
$stmt->execute([$user_id]);
$registrations = $stmt->fetchAll();

// Fetch favorites
$stmt = $pdo->prepare("
    SELECT e.* 
    FROM events e 
    JOIN user_favorites f ON e.id = f.event_id 
    WHERE f.user_id = ?
");
$stmt->execute([$user_id]);
$favorites = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <title>Profile | IT Hub Marocain</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous">
</head>

<body class="bg-black">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark border-bottom border-neon">
        <div class="container">
            <a class="navbar-brand font-display text-white" href="../index.php">IT HUB <span
                    class="text-neon">MA</span></a>
            <div>
                <span class="text-white me-3">Welcome, <span
                        class="text-neon"><?= htmlspecialchars($_SESSION['user_name']) ?></span></span>
                <a href="logout.php" class="btn btn-sm btn-outline-light">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container py-5 mt-5">
        <h2 class="text-white font-display mb-4">USER PROFILE</h2>

        <!-- My Registrations -->
        <div class="card bg-dark border-neon p-4 mb-4">
            <h5 class="text-neon mb-4"><i class="fas fa-ticket-alt me-2"></i> MY REGISTRATIONS</h5>
            <?php if (empty($registrations)): ?>
                <p class="text-white-50">No registrations yet.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-dark table-hover">
                        <thead>
                            <tr>
                                <th class="text-neon">EVENT</th>
                                <th class="text-neon">DATE</th>
                                <th class="text-neon">LOCATION</th>
                                <th class="text-neon">TICKET</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($registrations as $reg): ?>
                                <tr>
                                    <td><?= htmlspecialchars($reg['title']) ?></td>
                                    <td><?= date('M d, Y', strtotime($reg['event_date'])) ?></td>
                                    <td><?= htmlspecialchars($reg['location']) ?></td>
                                    <td><a href="../ticket.php?code=<?= $reg['ticket_code'] ?>"
                                            class="btn btn-sm btn-neon text-dark">VIEW</a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <!-- Favorites -->
        <div class="card bg-dark border-purple p-4">
            <h5 class="text-purple mb-4"><i class="fas fa-heart me-2"></i> MY FAVORITES</h5>
            <?php if (empty($favorites)): ?>
                <p class="text-white-50">No favorites yet. <a href="../events.php" class="text-neon">Browse events</a></p>
            <?php else: ?>
                <div class="row g-3">
                    <?php foreach ($favorites as $fav): ?>
                        <div class="col-md-4">
                            <div class="card bg-transparent border-secondary h-100">
                                <div class="card-body">
                                    <h6 class="text-white"><?= htmlspecialchars($fav['title']) ?></h6>
                                    <p class="text-white-50 small"><?= date('M d', strtotime($fav['event_date'])) ?></p>
                                    <a href="../event_details.php?id=<?= $fav['id'] ?>"
                                        class="btn btn-sm btn-outline-light">Details</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

</body>

</html>