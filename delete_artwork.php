<?php
$artworkId = $_GET['id'];
$deleteQuery = "DELETE FROM artworks WHERE id = ?";
$deleteStmt = $pdo->prepare($deleteQuery);
$deleteStmt->execute([$artworkId]);
header("Location: profile.php");
?> 