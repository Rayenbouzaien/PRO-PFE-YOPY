<?php
declare(strict_types=1);

// This script is intentionally CLI-only. Never expose account provisioning over HTTP.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit(1);
}

require_once __DIR__ . '/../config/database.php';

$username = trim((string) getenv('YOPY_ADMIN_USERNAME'));
$email = trim((string) getenv('YOPY_ADMIN_EMAIL'));
$password = (string) getenv('YOPY_ADMIN_PASSWORD');

if (!preg_match('/^[A-Za-z0-9_.-]{3,50}$/', $username)) {
    fwrite(STDERR, "YOPY_ADMIN_USERNAME must be 3–50 valid characters.\n");
    exit(1);
}
if ($email === '' || strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    fwrite(STDERR, "YOPY_ADMIN_EMAIL must be a valid email address.\n");
    exit(1);
}
if (strlen($password) < 16) {
    fwrite(STDERR, "YOPY_ADMIN_PASSWORD must contain at least 16 characters.\n");
    exit(1);
}

try {
    $pdo = Database::connect();

    $existing = $pdo->prepare(
        'SELECT id FROM users WHERE email = :email OR username = :username LIMIT 1'
    );
    $existing->execute([
        ':email' => $email,
        ':username' => $username,
    ]);

    if ($existing->fetchColumn() !== false) {
        fwrite(STDERR, "An account with that email or username already exists; no changes made.\n");
        exit(1);
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    if ($passwordHash === false) {
        throw new RuntimeException('Password hashing failed.');
    }

    $insert = $pdo->prepare(
        'INSERT INTO users (username, email, password_hash, role, plan, status)
         VALUES (:username, :email, :password_hash, :role, :plan, :status)'
    );
    $insert->execute([
        ':username' => $username,
        ':email' => $email,
        ':password_hash' => $passwordHash,
        ':role' => 'admin',
        ':plan' => 'premium',
        ':status' => 'active',
    ]);

    fwrite(STDOUT, "Administrator account created for {$email}.\n");
} catch (Throwable $error) {
    fwrite(STDERR, "Administrator provisioning failed. Verify database configuration and schema.\n");
    exit(1);
}
