<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM feedbacks WHERE id = $id");
    echo "<script>alert('Feedback deleted...'); window.location='view_feedbacks.php';</script>";
    exit();
}

// Get feedbacks with user names
$feedbacks = $conn->query("
    SELECT f.*, u.name AS user_name
    FROM feedbacks f
    JOIN users u ON f.user_id = u.id
    ORDER BY f.submitted_at DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Feedbacks - Admin</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>.star { color: gold; }</style>
</head>
<body>
<div class="container mt-4">
    <h3>User Feedbacks</h3>
    <?php while($fb = $feedbacks->fetch_assoc()): ?>
        <div class="card mb-3">
            <div class="card-body">
                <h5><?= htmlspecialchars($fb['user_name']) ?></h5>
                <p><?= nl2br(htmlspecialchars($fb['feedback'])) ?></p>
                <p>
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <span class="star"><?= $i <= $fb['rating'] ? '★' : '☆' ?></span>
                    <?php endfor; ?>
                </p>
                <small class="text-muted">Submitted at: <?= $fb['submitted_at'] ?></small><br><br>
                <a href="?delete=<?= $fb['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this feedback?');">Delete</a>
            </div>
        </div>
    <?php endwhile; ?>
</div>
</body>
</html>
