<?php
session_start();

function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function isModerator() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'moderator';
}

function isUser() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'user';
}
?> 