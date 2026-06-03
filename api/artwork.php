<?php
require '../Artconnect1/db.php';
require 'controllers/ArtworkController.php';

$artworkController = new ArtworkController($pdo);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];

    switch ($action) {
        case 'add':
            $userId = $_POST['user_id'];
            $title = $_POST['title'];
            $description = $_POST['description'];
            $imagePath = $_POST['image_path'];
            $result = $artworkController->addArtwork($userId, $title, $description, $imagePath);
            echo json_encode(['success' => $result]);
            break;

        case 'edit':
            $artworkId = $_POST['artwork_id'];
            $title = $_POST['title'];
            $description = $_POST['description'];
            $imagePath = $_POST['image_path'];
            $result = $artworkController->editArtwork($artworkId, $title, $description, $imagePath);
            echo json_encode(['success' => $result]);
            break;

        case 'delete':
            $artworkId = $_POST['artwork_id'];
            $result = $artworkController->removeArtwork($artworkId);
            echo json_encode(['success' => $result]);
            break;

        // Add more cases for other artwork operations
    }
}