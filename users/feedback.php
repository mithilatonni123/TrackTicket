<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $feedback = trim($_POST['feedback']);

    if (!empty($feedback)) {
        $stmt = $conn->prepare("INSERT INTO feedbacks (user_id, feedback) VALUES (?, ?)");
        $stmt->bind_param("is", $user_id, $feedback);
        if ($stmt->execute()) {
            echo "<script>alert('Thanks for your feedback...'); window.location='dashboard.php';</script>";
        } else {
            echo "Failed to submit feedback...";
        }
    } else {
        echo "Feedback is required...";
    }
} else {
    echo "Invalid request...";
}
?>
