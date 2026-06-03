<?php
// Database connection file

$host = 'localhost';
$user = 'root'; // Change this to your database username
$pass = ''; // Change this to your database password

try {
    // Connect to MySQL server
    $pdo = new PDO("mysql:host=$host;dbname=artconnect", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create the database if it doesn't exist
    $pdo->exec("CREATE DATABASE IF NOT EXISTS artconnect");

    // Connect to the newly created database
    $pdo->exec("USE artconnect");

    // Create the users table if it doesn't exist
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            user_role VARCHAR(50) DEFAULT 'user',
            profile_picture VARCHAR(255)
        )
    ");

    // Create the artworks table if it doesn't exist
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS artworks (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            title VARCHAR(100),
            description TEXT,
            image_path VARCHAR(255),
            FOREIGN KEY (user_id) REFERENCES users(id)
        )
    ");

    // Create tags table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS tags (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(50) NOT NULL UNIQUE
        )
    ");

    // Create artwork_tags table for many-to-many relationship
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS artwork_tags (
            artwork_id INT NOT NULL,
            tag_id INT NOT NULL,
            PRIMARY KEY (artwork_id, tag_id),
            FOREIGN KEY (artwork_id) REFERENCES artworks(id),
            FOREIGN KEY (tag_id) REFERENCES tags(id)
        )
    ");

    // Add comment_count column to artworks table if it doesn't exist
    $pdo->exec("
        ALTER TABLE artworks 
        ADD COLUMN IF NOT EXISTS comment_count INT DEFAULT 0
    ");

    // Add created_at column to artworks table if it doesn't exist
    $pdo->exec("
        ALTER TABLE artworks 
        ADD COLUMN IF NOT EXISTS created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ");

    // Add likes table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS likes (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            artwork_id INT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id),
            FOREIGN KEY (artwork_id) REFERENCES artworks(id),
            UNIQUE KEY unique_like (user_id, artwork_id)
        )
    ");

    // Add comments table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS comments (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            artwork_id INT NOT NULL,
            comment TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id),
            FOREIGN KEY (artwork_id) REFERENCES artworks(id)
        )
    ");

    // Comment out or remove this line
    // echo "Database and tables created successfully!";
} catch (PDOException $e) {
    error_log($e->getMessage());
    die("Database connection failed.");
}
?> 