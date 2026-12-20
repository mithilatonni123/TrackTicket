<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

// Insert Announcement
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_announcement'])) {
    $title = $_POST['title'];
    $msg = $_POST['message'];
    $stmt = $conn->prepare("INSERT INTO announcements (title, message) VALUES (?, ?)");
    $stmt->bind_param("ss", $title, $msg);
    $stmt->execute();
}

// Update Announcement
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_announcement'])) {
    $stmt = $conn->prepare("UPDATE announcements SET title=?, message=? WHERE id=?");
    $stmt->bind_param("ssi", $_POST['title'], $_POST['message'], $_POST['id']);
    $stmt->execute();
}

// Delete Announcement
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM announcements WHERE id=$id");
}

// Get edit data if needed
$edit = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $edit = $conn->query("SELECT * FROM announcements WHERE id=$id")->fetch_assoc();
}

// Fetch all
$all = $conn->query("SELECT * FROM announcements ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Announcements</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h3><?= $edit ? 'Edit Announcement' : 'Add Announcement' ?></h3>

    <form method="post" class="mb-4">
        <?php if ($edit): ?>
            <input type="hidden" name="id" value="<?= $edit['id'] ?>">
        <?php endif; ?>
        <input type="text" name="title" class="form-control mb-2" placeholder="Title" required value="<?= $edit['title'] ?? '' ?>">
        <textarea name="message" class="form-control mb-2" placeholder="Message..." required><?= $edit['message'] ?? '' ?></textarea>
        <button type="submit" name="<?= $edit ? 'update_announcement' : 'add_announcement' ?>" class="btn btn-<?= $edit ? 'info' : 'primary' ?>">
            <?= $edit ? 'Update' : 'Add' ?>
        </button>
    </form>

    <h4>All Announcements</h4>
    <?php while($a = $all->fetch_assoc()): ?>
        <div class="alert alert-info">
            <strong><?= $a['title'] ?></strong>: <?= $a['message'] ?>
            <br><small><?= $a['created_at'] ?></small><br>
            <a href="?edit=<?= $a['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
            <a href="?delete=<?= $a['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this?');">Delete</a>
        </div>
    <?php endwhile; ?>
</div>
</body>
</html>
