<?php
// One-time script to create/update the primary admin account.
// Run once after deploying, then delete this file for security.

require_once __DIR__ . '/db.php';

$username = 'admin';
$email = 'admin@site.test';
$password = 'amadues@2025';

try {
    $pdo = get_pdo();
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO admins (name, email, password_hash) VALUES (:name, :email, :hash)
            ON DUPLICATE KEY UPDATE name = VALUES(name), password_hash = VALUES(password_hash)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':name' => $username, ':email' => $email, ':hash' => $hash]);
    echo "Admin upsert complete for username 'admin' and email {$email}.\n";
} catch (Throwable $e) {
    http_response_code(500);
    echo 'Error: ' . $e->getMessage();
}

