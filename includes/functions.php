<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/db.php';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']);
}

function currentUserId(): ?int
{
    return $_SESSION['user_id'] ?? null;
}

function currentUserRole(): ?string
{
    return $_SESSION['role'] ?? null;
}

function isAdmin(): bool
{
    return currentUserRole() === 'admin';
}

function redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}

