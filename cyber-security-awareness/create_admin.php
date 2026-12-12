<?php
// Run once from the command line: php create_admin.php
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("This secure setup tool must run from the command line.\n");
}
require_once __DIR__ . '/config/database.php';

$username = trim((string)($argv[1] ?? ''));
$password = (string)($argv[2] ?? '');
if ($username === '' || $password === '') {
    exit("Usage: php create_admin.php <username> <strong-password>\n");
}
if (strlen($username) > 100 || strlen($password) < 12) {
    exit("Username must be 100 characters or fewer and password at least 12 characters.\n");
}

try {
    $pdo = databaseConnection();
    $stmt = $pdo->prepare('SELECT id FROM admin WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    if ($stmt->fetch()) {
        exit("That admin username already exists.\n");
    }
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $insert = $pdo->prepare('INSERT INTO admin (username, password_hash) VALUES (?, ?)');
    $insert->execute([$username, $hash]);
    echo "Admin account created securely.\n";
} catch (Throwable $e) {
    exit("Database error: " . $e->getMessage() . "\n");
}
