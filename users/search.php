<?php
// Process search
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $from = $_GET['from'];
    $to = $_GET['to'];
    $date = $_GET['date'];

    $stmt = $conn->prepare("SELECT * FROM trains 
                          WHERE from_station LIKE ? 
                          AND to_station LIKE ?");
    $stmt->bind_param("ss", "%$from%", "%$to%");
    $stmt->execute();
    $trains = $stmt->get_result();
}
?>

<!-- Search Form -->
<form method="get">
    <select name="from" required>
        <option value="">From Station</option>
        <!-- Populate stations from DB -->
    </select>
    
    <select name="to" required>
        <option value="">To Station</option>
    </select>
    
    <input type="date" name="date" required>
    
    <button type="submit">Search Trains</button>
</form>

<!-- Display Results -->
<?php foreach($trains as $train): ?>
<div class="train-card">
    <h3><?= $train['name'] ?></h3>
    <p>Departure: <?= $train['departure_time'] ?></p>
    <a href="book.php?train_id=<?= $train['id'] ?>" class="btn btn-primary">
        Book Now
    </a>
</div>
<?php endforeach; ?>