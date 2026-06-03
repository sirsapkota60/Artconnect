<?php
require_once 'db.php';

$query = $_GET['query'] ?? '';

$suggestionsStmt = $pdo->prepare("SELECT title FROM artworks WHERE title LIKE ? LIMIT 5");
$suggestionsStmt->execute(['%' . $query . '%']);
$suggestions = $suggestionsStmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($suggestions);
?> 