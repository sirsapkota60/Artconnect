<?php
require_once '../db.php';

header('Content-Type: application/json');

$stmt = $pdo->prepare("SELECT * FROM artworks");
$stmt->execute();
$artworks = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($artworks);
?> 