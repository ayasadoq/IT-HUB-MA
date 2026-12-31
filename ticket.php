<?php
require_once 'config/database.php';
$pageTitle = "Your Ticket | IT Hub Marocain";
$code = trim($_GET['code'] ?? '');
if ($code === '') {
    http_response_code(400);
    exit('A ticket code is required.');
}

$stmt = $pdo->prepare("
    SELECT r.*, e.title as event_title, e.event_date, e.location
    FROM registrations r
    JOIN events e ON r.event_id = e.id
    WHERE r.ticket_code = ?
");
$stmt->execute([$code]);
$ticket = $stmt->fetch();
if (!$ticket) {
    http_response_code(404);
    exit('Ticket not found.');
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Ticket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg==" crossorigin="anonymous"></script>
</head>

<body class="bg-black d-flex align-items-center justify-content-center min-vh-100">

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
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&amp;data=<?= rawurlencode($ticket['ticket_code']) ?>&amp;color=FF6A00&amp;bgcolor=000000"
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
                filename: <?= json_encode('ITHub_Ticket_' . $ticket['ticket_code'] . '.pdf') ?>,
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2, backgroundColor: '#050505' },
                jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
            };
            html2pdf().set(opt).from(element).save();
        }
    </script>

</body>

</html>