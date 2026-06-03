<?php

class Artwork {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getArtworksByUserId($userId) {
        $stmt = $this->pdo->prepare("SELECT * FROM artworks WHERE user_id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function createArtwork($userId, $title, $description, $imagePath) {
        $stmt = $this->pdo->prepare("INSERT INTO artworks (user_id, title, description, image_path) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$userId, $title, $description, $imagePath]);
    }

    public function updateArtwork($id, $title, $description, $imagePath) {
        $stmt = $this->pdo->prepare("UPDATE artworks SET title = ?, description = ?, image_path = ? WHERE id = ?");
        return $stmt->execute([$title, $description, $imagePath, $id]);
    }

    public function deleteArtwork($id) {
        $stmt = $this->pdo->prepare("DELETE FROM artworks WHERE id = ?");
        return $stmt->execute([$id]);
    }
} 