<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM trains WHERE id = $id");
    header('Location: manage_trains.php');
    exit();
}

if (isset($_POST['update'])) {
    $id = $_POST['train_id'];
    $name = $_POST['name'];
    $from = $_POST['from_station'];
    $to = $_POST['to_station'];
    $time = $_POST['departure_time'];
    $seats = $_POST['seats'];

    $stmt = $conn->prepare("UPDATE trains SET name=?, from_station=?, to_station=?, departure_time=?, seats=? WHERE id=?");
    $stmt->bind_param("ssssii", $name, $from, $to, $time, $seats, $id);
    $stmt->execute();
    header("Location: manage_trains.php");
    exit();
}

if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $from = $_POST['from_station'];
    $to = $_POST['to_station'];
    $time = $_POST['departure_time'];
    $seats = $_POST['seats'];

    $stmt = $conn->prepare("INSERT INTO trains (name, from_station, to_station, departure_time, seats) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssi", $name, $from, $to, $time, $seats);
    $stmt->execute();
    header("Location: manage_trains.php");
    exit();
}

$trains = $conn->query("SELECT * FROM trains ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Trains</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .card-shadow {
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        .btn-space {
            margin-right: 5px;
        }
        .table th {
            background-color: #343a40;
            color: white;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <div class="card card-shadow mb-4">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">🚆 Add New Train</h4>
        </div>
        <div class="card-body">
            <form method="post">
                <div class="form-row">
                    <div class="col-md-3 mb-2">
                        <input type="text" name="name" class="form-control" placeholder="Train Name" required>
                    </div>
                    <div class="col-md-2 mb-2">
                        <input type="text" name="from_station" class="form-control" placeholder="From" required>
                    </div>
                    <div class="col-md-2 mb-2">
                        <input type="text" name="to_station" class="form-control" placeholder="To" required>
                    </div>
                    <div class="col-md-2 mb-2">
                        <input type="time" name="departure_time" class="form-control" required>
                    </div>
                    <div class="col-md-1 mb-2">
                        <input type="number" name="seats" class="form-control" placeholder="Seats" required>
                    </div>
                    <div class="col-md-2 mb-2">
                        <button type="submit" name="add" class="btn btn-success w-100">➕ Add Train</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card card-shadow">
        <div class="card-header bg-dark text-white">
            <h4 class="mb-0">🚉 All Trains</h4>
        </div>
        <div class="card-body p-0">
            <table class="table table-bordered table-striped mb-0">
                <thead>
                    <tr>
                        <th>Train</th>
                        <th>Route</th>
                        <th>Departure</th>
                        <th>Seats</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($train = $trains->fetch_assoc()): ?>
                    <tr>
                        <form method="post">
                            <input type="hidden" name="train_id" value="<?= $train['id'] ?>">
                            <td><input type="text" name="name" value="<?= $train['name'] ?>" class="form-control" required></td>
                            <td>
                                <div class="form-row">
                                    <div class="col"><input type="text" name="from_station" value="<?= $train['from_station'] ?>" class="form-control" required></div>
                                    <div class="col"><input type="text" name="to_station" value="<?= $train['to_station'] ?>" class="form-control" required></div>
                                </div>
                            </td>
                            <td><input type="time" name="departure_time" value="<?= $train['departure_time'] ?>" class="form-control" required></td>
                            <td><input type="number" name="seats" value="<?= $train['seats'] ?>" class="form-control" required></td>
                            <td>
                                <button type="submit" name="update" class="btn btn-sm btn-primary btn-space">💾 Update</button>
                                <a href="?delete=<?= $train['id'] ?>" class="btn btn-sm btn-danger btn-space" onclick="return confirm('Delete this train?')">🗑️ Delete</a>
                                <a href="manage_train_classes.php?train_id=<?= $train['id'] ?>" class="btn btn-sm btn-warning">🛋️ Manage Classes</a>
                            </td>
                        </form>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <a href="dashboard.php" class="btn btn-secondary mt-4">⬅️ Back to Dashboard</a>
</div>
</body>
</html>
