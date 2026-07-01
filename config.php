<?php
require_once __DIR__ . '/database/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isAdmin(): bool
{
    return isset($_SESSION['user_id'], $_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function isStudent(): bool
{
    return isset($_SESSION['user_id'], $_SESSION['role']) && $_SESSION['role'] === 'student';
}

function redirect(string $path): void
{
    header('Location: ' . $path);
    exit();
}
