<?php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../helpers.php';

if (session_status() === PHP_SESSION_NONE) session_start();
require_login_or_fail();

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    fail('Method not allowed', 405);
}

$current = $_POST['current_password'] ?? '';
$new = $_POST['new_password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';

if (!$current || !$new || !$confirm) {
    fail('All fields are required.');
}

if ($new !== $confirm) {
    fail('New passwords do not match.');
}

if (strlen($new) < 8) {
    fail('New password must be at least 8 characters.');
}

$pdo = get_pdo();
$adminId = (int)($_SESSION[ADMIN_SESSION_KEY] ?? 0);

$stmt = $pdo->prepare('SELECT password_hash FROM admins WHERE id = ?');
$stmt->execute([$adminId]);
$row = $stmt->fetch();
if (!$row || !password_verify($current, $row['password_hash'])) {
    fail('Current password is incorrect.', 401);
}

$newHash = password_hash($new, PASSWORD_DEFAULT);
$upd = $pdo->prepare('UPDATE admins SET password_hash = ? WHERE id = ?');
$upd->execute([$newHash, $adminId]);

ok(['message' => 'Password updated successfully']);

