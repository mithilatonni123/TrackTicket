<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = (int)$_SESSION['user_id'];
    $train_id = filter_input(INPUT_POST, 'train_id', FILTER_VALIDATE_INT);
    $class_id = filter_input(INPUT_POST, 'class_id', FILTER_VALIDATE_INT);
    $seats_booked = filter_input(INPUT_POST, 'seats_booked', FILTER_VALIDATE_INT);
    $journey_date = $_POST['journey_date'] ?? '';
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $journey_date);
    if (!$train_id || !$class_id || !$seats_booked || $seats_booked < 1 || !$date || $date->format('Y-m-d') !== $journey_date || $date < new DateTimeImmutable('today')) {
        http_response_code(400); exit('Invalid train, class, seats, or journey date.');
    }
    $conn->begin_transaction();
    try {
        // Lock train row so concurrent bookings cannot exceed capacity.
        $stmt = $conn->prepare('SELECT seats FROM trains WHERE id=? FOR UPDATE');
        $stmt->bind_param('i', $train_id); $stmt->execute();
        $train = $stmt->get_result()->fetch_assoc();
        if (!$train) throw new Exception('Train not found.');
        $stmt = $conn->prepare('SELECT id FROM train_classes WHERE id=? AND train_id=?');
        $stmt->bind_param('ii', $class_id, $train_id); $stmt->execute();
        if (!$stmt->get_result()->fetch_assoc()) throw new Exception('Invalid class for this train.');
        $stmt = $conn->prepare('SELECT COALESCE(SUM(seats_booked),0) AS booked FROM bookings WHERE train_id=? AND journey_date=?');
        $stmt->bind_param('is', $train_id, $journey_date); $stmt->execute();
        $booked = (int)$stmt->get_result()->fetch_assoc()['booked'];
        if ($booked + $seats_booked > (int)$train['seats']) throw new Exception('Not enough available seats for this date.');
        $stmt = $conn->prepare("INSERT INTO bookings (user_id,train_id,journey_date,seats_booked,class_id,payment_status) VALUES (?,?,?,?,?,'pending')");
        $stmt->bind_param('iisii', $user_id, $train_id, $journey_date, $seats_booked, $class_id);
        $stmt->execute(); $booking_id = $conn->insert_id;
        $conn->commit();
        header('Location: payment.php?booking_id='.$booking_id); exit;
    } catch (Throwable $e) {
        $conn->rollback(); http_response_code(400);
        exit('Booking failed: '.htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
    }
} else { http_response_code(405); echo 'Invalid request.'; }
?>