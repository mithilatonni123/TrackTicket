<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch announcements
$announcements = $conn->query("SELECT * FROM announcements ORDER BY created_at DESC LIMIT 3");

// Handle train search
$search_result = null;
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['search'])) {
    $from = $_POST['from_station'];
    $to = $_POST['to_station'];

    $search_stmt = $conn->prepare("SELECT * FROM trains WHERE LOWER(from_station) = LOWER(?) AND LOWER(to_station) = LOWER(?)");
    $search_stmt->bind_param("ss", $from, $to);
    $search_stmt->execute();
    $search_result = $search_stmt->get_result();
}

// Fetch bookings
$booking_query = $conn->prepare("
    SELECT b.id, t.name AS train_name, t.from_station, t.to_station, b.journey_date, b.seats_booked, b.payment_status, b.payment_date
    FROM bookings b
    JOIN trains t ON b.train_id = t.id
    WHERE b.user_id = ?
    ORDER BY b.journey_date DESC
");
$booking_query->bind_param("i", $user_id);
$booking_query->execute();
$bookings = $booking_query->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Dashboard - OTTMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to bottom right, #eef2f3, #8e9eab);
            font-family: 'Segoe UI', sans-serif;
        }

        .hero {
            background: url('https://cdn.pixabay.com/photo/2015/01/28/23/35/train-615429_960_720.jpg') no-repeat center center;
            background-size: cover;
            color: white;
            padding: 50px;
            text-align: center;
            border-radius: 12px;
        }

        .hero h1 {
            font-size: 2.8rem;
            font-weight: bold;
        }

        .train-icon {
            animation: moveTrain 5s linear infinite;
            font-size: 2rem;
            margin-right: 10px;
        }

        @keyframes moveTrain {
            0% { transform: translateX(0); }
            100% { transform: translateX(100px); }
        }

        .card {
            border-radius: 12px;
        }

        .btn {
            border-radius: 20px;
        }

        .footer {
            text-align: center;
            margin-top: 50px;
            color: #555;
        }
    </style>
</head>
<body>

<div class="container my-4">

    <div class="hero mb-4">
        <i class="fas fa-train train-icon"></i>
        <h1>Welcome to Online Train Ticket Management System</h1>
        <p>Search, Book, and Manage your train journeys easily</p>
        <a href="logout.php" class="btn btn-light mt-3">Logout</a>
    </div>

    <!-- Announcements -->
    <div class="mb-4">
        <h4><i class="fas fa-bullhorn text-primary"></i> Latest Announcements</h4>
        <?php while($a = $announcements->fetch_assoc()): ?>
            <div class="alert alert-info shadow-sm">
                <strong><?= htmlspecialchars($a['title']) ?>:</strong> <?= htmlspecialchars($a['message']) ?> <br>
                <small><i><?= $a['created_at'] ?></i></small>
            </div>
        <?php endwhile; ?>
    </div>

    <!-- Train Search Form -->
    <div class="card mb-4 shadow">
        <div class="card-header bg-primary text-white">
            <i class="fas fa-search"></i> Search Trains
        </div>
        <div class="card-body">
            <form method="post">
                <div class="row g-3">
                    <div class="col-md-4">
                        <input type="text" name="from_station" class="form-control" placeholder="From Station" required>
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="to_station" class="form-control" placeholder="To Station" required>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" name="search" class="btn btn-success w-100">Search Trains</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Train Search Results -->
    <?php if ($search_result && $search_result->num_rows > 0): ?>
        <h5>Available Trains</h5>
        <table class="table table-hover shadow-sm">
            <thead class="table-dark">
                <tr>
                    <th>Train</th>
                    <th>Departure</th>
                    <th>Seats</th>
                    <th>Book</th>
                </tr>
            </thead>
            <tbody>
            <?php while($train = $search_result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($train['name']) ?></td>
                    <td><?= htmlspecialchars($train['departure_time']) ?></td>
                    <td><?= htmlspecialchars($train['seats']) ?></td>
                    <td>
                        <form method="post" action="book.php" class="row g-1">
                            <input type="hidden" name="train_id" value="<?= $train['id'] ?>">
                            <div class="col-md-4">
                                <select name="class_id" class="form-select" required>
                                    <option value="">Class</option>
                                    <?php
                                    $stmt = $conn->prepare("SELECT id, class_name, fare FROM train_classes WHERE train_id = ?");
                                    $stmt->bind_param("i", $train['id']);
                                    $stmt->execute();
                                    $classes = $stmt->get_result();
                                    while ($class = $classes->fetch_assoc()):
                                    ?>
                                        <option value="<?= $class['id'] ?>"><?= htmlspecialchars($class['class_name']) ?> (৳<?= $class['fare'] ?>)</option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <input type="date" name="journey_date" class="form-control" required>
                            </div>
                            <div class="col-md-2">
                                <input type="number" name="seats_booked" min="1" max="<?= $train['seats'] ?>" class="form-control" required>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-sm btn-primary w-100">Book</button>
                            </div>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    <?php elseif ($search_result): ?>
        <div class="alert alert-warning">No trains found for that route.</div>
    <?php endif; ?>

    <!-- Bookings -->
    <div class="mt-5">
        <h4><i class="fas fa-ticket-alt text-success"></i> Your Bookings</h4>
        <?php if ($bookings->num_rows > 0): ?>
            <table class="table table-striped table-bordered shadow-sm">
                <thead class="table-secondary">
                    <tr>
                        <th>Train</th>
                        <th>Route</th>
                        <th>Date</th>
                        <th>Seats</th>
                        <th>Payment</th>
                        <th>Download</th>
                        <th>Cancel</th>
                    </tr>
                </thead>
                <tbody>
                <?php while($b = $bookings->fetch_assoc()): ?>
                    <tr>
                        <td><?= $b['train_name'] ?></td>
                        <td><?= $b['from_station'] ?> → <?= $b['to_station'] ?></td>
                        <td><?= $b['journey_date'] ?></td>
                        <td><?= $b['seats_booked'] ?></td>
                        <td>
                            <?php if ($b['payment_status'] == 'paid'): ?>
                                <span class="badge bg-success">Paid</span><br>
                                <small><?= $b['payment_date'] ?></small>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark">Pending</span><br>
                                <a href="payment.php?booking_id=<?= $b['id'] ?>" class="btn btn-sm btn-primary mt-1">Pay Now</a>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($b['payment_status'] == 'paid'): ?>
                                <a href="download_ticket.php?booking_id=<?= $b['id'] ?>" class="btn btn-info btn-sm">Download</a>
                            <?php else: ?>
                                <button class="btn btn-secondary btn-sm" disabled>Download</button>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="cancel_ticket.php?booking_id=<?= $b['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Cancel this ticket?');">Cancel</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="text-muted">No bookings yet.</p>
        <?php endif; ?>
    </div>

    <!-- Feedback -->
    <div class="card mt-5 shadow-sm">
        <div class="card-header bg-warning">
            <i class="fas fa-comment-alt"></i> Feedback
        </div>
        <div class="card-body">
            <form method="post" action="feedback.php">
                <div class="mb-3">
                    <textarea name="feedback" class="form-control" placeholder="Write your feedback..." required></textarea>
                </div>
                <div class="mb-3">
                    <label>Rating:</label><br>
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <label class="me-2"><input type="radio" name="rating" value="<?= $i ?>" required> <?= $i ?>⭐</label>
                    <?php endfor; ?>
                </div>
                <button type="submit" class="btn btn-warning">Submit Feedback</button>
            </form>
        </div>
    </div>

    <div class="footer mt-5">
        <p>© 2025 Online Train Ticket Management System | All rights reserved</p>
    </div>

</div>

</body>
</html>
