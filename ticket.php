<?php
require_once 'config/database.php';
$pageTitle = "Your Ticket | IT Hub Marocain";
// Not including full header to keep ticket clean for PDF, but we need styles
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Ticket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
</head>

<body class="bg-black d-flex align-items-center justify-content-center min-vh-100">

    <?php
    $code = isset($_GET['code']) ? $_GET['code'] : '';
    // Mock data for display if DB empty
    $ticket = [
        'full_name' => 'Tech Enthusiast',
        'ticket_code' => $code,
        'event_title' => 'NEON TECH SUMMIT 2025',
        'event_date' => '2025-12-25 10:00:00',
        'location' => 'Technopark, Casablanca'
    ];

    // Try to fetch real data
    if ($code) {
        try {
            $stmt = $pdo->prepare("
            SELECT r.*, e.title as event_title, e.event_date, e.location 
            FROM registrations r 
            JOIN events e ON r.event_id = e.id 
            WHERE r.ticket_code = ?
        ");
            $stmt->execute([$code]);
            $data = $stmt->fetch();
            if ($data)
                $ticket = $data;
        } catch (PDOException $e) { /* Ignore */
        }
    }
    ?>

    <div class="container text-center">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div id="ticket-content" class="card bg-dark border-neon position-relative overflow-hidden mb-4">
                    <div class="card-body p-0">
                        <div class="row g-0">
                            <!-- Left Stub -->
                            <div class="col-8 p-4 text-start border-end border-secondary">
                                <h6 class="text-neon mb-2">ADMIT ONE</h6>
                                <h2 class="text-white font-display mb-3"><?= htmlspecialchars($ticket['event_title']) ?>
                                </h2>

                                <div class="mb-3">
                                    <small class="text-muted d-block">NAME</small>
                                    <span
                                        class="text-white fw-bold"><?= htmlspecialchars($ticket['full_name']) ?></span>
                                </div>

                                <div class="row">
                                    <div class="col-6">
                                        <small class="text-muted d-block">DATE</small>
                                        <span
                                            class="text-white"><?= date('M d, Y', strtotime($ticket['event_date'])) ?></span>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted d-block">TIME</small>
                                        <span
                                            class="text-white"><?= date('H:i', strtotime($ticket['event_date'])) ?></span>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Stub (QR) -->
                            <div
                                class="col-4 p-4 d-flex flex-column align-items-center justify-content-center bg-neon-dark">
                                <!-- Mock QR Code -->
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=<?= $ticket['ticket_code'] ?>&color=FF6A00&bgcolor=000000"
                                    alt="QR Code" class="img-fluid mb-2 border border-neon p-1">
                                <small class="text-white font-monospace small"><?= $ticket['ticket_code'] ?></small>
                            </div>
                        </div>
                    </div>
                    <!-- Decorative Elements -->
                    <div class="position-absolute start-0 top-50 translate-middle rounded-circle bg-black border-end border-neon"
                        style="width: 30px; height: 30px;"></div>
                    <div class="position-absolute end-0 top-50 translate-middle rounded-circle bg-black border-start border-neon"
                        style="width: 30px; height: 30px;"></div>
                </div>

                <div class="d-grid gap-3 d-md-block">
                    <button onclick="downloadPDF()" class="btn btn-neon btn-lg fw-bold"><i
                            class="fas fa-file-download me-2"></i> DOWNLOAD PDF</button>
                    <a href="index.php" class="btn btn-outline-light btn-lg fw-bold">RETURN HOME</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        function downloadPDF() {
            const element = document.getElementById('ticket-content');
            const opt = {
                margin: 10,
                filename: 'ITHub_Ticket_<?= $ticket['ticket_code'] ?>.pdf',
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2, backgroundColor: '#050505' },
                jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
            };
            html2pdf().set(opt).from(element).save();
        }
    </script>

</body>

</html>