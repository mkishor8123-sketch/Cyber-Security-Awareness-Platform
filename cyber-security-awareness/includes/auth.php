<?php
declare(strict_types=1);
require_once __DIR__ . '/functions.php';

function isAdminLoggedIn(): bool
{
    return isset($_SESSION['admin_id'], $_SESSION['admin_username']);
}

function requireAdmin(): void
{
    if (!isAdminLoggedIn()) {
        redirect('login.php');
    }
}
