<?php
require 'header.php';
require_once 'db.php';

// Fetch events
$eventsStmt = $pdo->prepare("SELECT * FROM events ORDER BY event_date ASC");
$eventsStmt->execute();
$events = $eventsStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-4">
    <h2>Events & Contests</h2>
    <p>Stay updated on upcoming art events and contests.</p>
    <ul class="list-group">
        <?php foreach ($events as $event): ?>
            <li class="list-group-item">
                <strong><?php echo htmlspecialchars($event['title']); ?></strong> - <?php echo date('F j, Y', strtotime($event['event_date'])); ?>
                <a href="event.php?id=<?php echo $event['id']; ?>" class="btn btn-info float-right">View Details</a>
            </li>
        <?php endforeach; ?>
    </ul>
</div>

<?php
require 'footer.php';
?> 