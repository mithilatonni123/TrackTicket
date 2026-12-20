<?php
session_start();
require_once __DIR__ . '/../includes/db.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$user_id = (int)$_SESSION['user_id'];
$booking_id = filter_input(INPUT_GET, 'booking_id', FILTER_VALIDATE_INT);
if (!$booking_id || $booking_id < 1) { http_response_code(400); exit('Invalid booking ID.'); }
$stmt = $conn->prepare("SELECT b.*, t.name AS train_name, t.from_station, t.to_station, c.class_name, c.fare FROM bookings b JOIN trains t ON b.train_id=t.id LEFT JOIN train_classes c ON b.class_id=c.id WHERE b.id=? AND b.user_id=?");
$stmt->bind_param('ii', $booking_id, $user_id);
$stmt->execute();
$booking = $stmt->get_result()->fetch_assoc();
if (!$booking) { http_response_code(404); exit('Booking not found.'); }
if ($booking['fare'] === null) { exit('This booking has no valid travel class. Contact admin.'); }
$total = (float)$booking['fare'] * (int)$booking['seats_booked'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['payment_csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(403); exit('Invalid form token.'); }
    // DEMO ONLY: This does not verify real-world payment.
    $update = $conn->prepare("UPDATE bookings SET payment_status='paid', payment_date=NOW() WHERE id=? AND user_id=? AND payment_status='pending'");
    $update->bind_param('ii', $booking_id, $user_id);
    $update->execute();
    header('Location: dashboard.php'); exit;
}
$_SESSION['payment_csrf'] = bin2hex(random_bytes(24));
$qrError = null;
$qrData = null;
if ($booking['payment_status'] !== 'paid') {
    if (!extension_loaded('gd') || !function_exists('imagecreate')) {
        $qrError = 'PHP GD extension is disabled. Enable extension=gd in XAMPP php.ini, then restart Apache.';
    } else {
        require_once __DIR__ . '/phpqrcode/qrlib.php';
        $qr_text = 'OTTMS DEMO PAYMENT\nBooking ID: '.$booking_id.'\nAmount BDT: '.number_format($total,2,'.','');
        ob_start();
        try { QRcode::png($qr_text, false, QR_ECLEVEL_L, 4); $png = ob_get_clean(); $qrData = 'data:image/png;base64,'.base64_encode($png); }
        catch (Throwable $e) { ob_end_clean(); $qrError = 'QR generation failed. Check PHP GD extension and QR library.'; }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment - OTTMS</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h3>Pay for Booking #<?= $booking_id ?></h3>
    <p><strong>Train:</strong> <?= htmlspecialchars($booking['train_name']) ?></p>
    <p><strong>Class:</strong> <?= htmlspecialchars($booking['class_name']) ?> (৳<?= $booking['fare'] ?>)</p>
    <p><strong>Seats:</strong> <?= $booking['seats_booked'] ?></p>
    <p><strong>Total:</strong> <strong>৳<?= $total ?></strong></p>

    <div class="alert alert-warning">DEMO PAYMENT ONLY — no actual payment is collected or verified. Do not send money to any number shown in this project.</div>
    <h5 class="mt-4">Demo payment QR</h5>

    <?php if ($booking['payment_status'] === 'paid'): ?>
        <div class="alert alert-success">This booking is already marked paid.</div>
    <?php elseif ($qrData): ?>
        <img src="<?= htmlspecialchars($qrData, ENT_QUOTES, 'UTF-8') ?>" alt="Demo payment QR" style="max-width:240px"><br><br>
    <?php else: ?>
        <div class="alert alert-danger"><?= htmlspecialchars($qrError ?? 'QR code unavailable.', ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <?php if ($booking['payment_status'] !== 'paid'): ?>
    <form method="post">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['payment_csrf'], ENT_QUOTES, 'UTF-8') ?>">
        <button type="submit" class="btn btn-success">Mark as Paid (Demo Only)</button>
    </form>
    <?php endif; ?>
    <a class="btn btn-outline-secondary mt-3" href="dashboard.php">Back to dashboard</a>
</div>
</body>
</html>
