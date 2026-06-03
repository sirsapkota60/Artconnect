<?php

require_once 'models/Artwork.php';

class ArtworkController {
    private $artworkModel;
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->artworkModel = new Artwork($pdo);
    }

    public function getArtworks($userId) {
        return $this->artworkModel->getArtworksByUserId($userId);
    }

    public function addArtwork($userId, $title, $description, $imagePath, $category, $tags) {
        $stmt = $this->pdo->prepare("INSERT INTO artworks (user_id, title, description, image_path, category, tags) VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$userId, $title, $description, $imagePath, $category, $tags]);
    }

    public function editArtwork($id, $title, $description, $imagePath) {
        return $this->artworkModel->updateArtwork($id, $title, $description, $imagePath);
    }

    public function removeArtwork($id) {
        return $this->artworkModel->deleteArtwork($id);
    }
} 