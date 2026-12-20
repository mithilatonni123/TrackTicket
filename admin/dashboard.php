<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - OTTMS</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .card-btn {
            min-height: 100px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center mb-4">🚉 Admin Dashboard - OTTMS</h2>

    <div class="row">
        <div class="col-md-4 mb-4">
            <a href="manage_trains.php" class="btn btn-primary w-100 card-btn">Manage Trains</a>
        </div>
        <div class="col-md-4 mb-4">
            <a href="manage_announcements.php" class="btn btn-info w-100 card-btn">Manage Announcements</a>
        </div>
        <div class="col-md-4 mb-4">
            <a href="view_feedbacks.php" class="btn btn-dark w-100 card-btn">View User Feedback</a>
        </div>
        <div class="col-md-4 mb-4">
            <a href="logout.php" class="btn btn-danger w-100 card-btn">Logout</a>
        </div>
    </div>
</div>
</body>
</html>
