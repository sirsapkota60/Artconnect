<?php
require 'header.php';
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $eventDate = $_POST['event_date'];
    $userId = $_SESSION['user_id'];

    $stmt = $pdo->prepare("INSERT INTO events (title, description, event_date, user_id) VALUES (?, ?, ?, ?)");
    $stmt->execute([$title, $description, $eventDate, $userId]);

    header('Location: events.php');
    exit();
}
?>

<div class="container mt-4">
    <h2 class="text-center mb-4">Create New Event</h2>
    <form method="post" class="shadow p-4 rounded bg-light">
        <div class="form-group">
            <label for="title">Event Title</label>
            <input type="text" class="form-control" id="title" name="title" required>
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
        </div>
        <div class="form-group">
            <label for="event_date">Event Date</label>
            <input type="date" class="form-control" id="event_date" name="event_date" required>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Create Event</button>
    </form>
</div>

<?php
require 'footer.php';
?> 