<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../helpers.php';

$pdo = get_pdo();
$identifier = $_POST['identifier'] ?? ($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($identifier) || empty($password)) {
    fail('Username/Email and password are required.');
}

$stmt = $pdo->prepare("SELECT id, password_hash FROM admins WHERE email = ? OR name = ? LIMIT 1");
$stmt->execute([$identifier, $identifier]);
$admin = $stmt->fetch();

if ($admin && password_verify($password, $admin['password_hash'])) {
    session_regenerate_id(true);
    $_SESSION[ADMIN_SESSION_KEY] = $admin['id'];
    ok(['message' => 'Login successful']);
} else {
    fail('Invalid credentials.', 401);
}
