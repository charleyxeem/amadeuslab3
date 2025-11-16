<?php
require_once __DIR__ . '/../auth/guard.php';
require_once __DIR__ . '/../db.php';

if (isset($_GET['id'])) {
    $pdo = get_pdo();
    $stmt = $pdo->prepare("DELETE FROM portfolio_items WHERE id = ?");
    $stmt->execute([$_GET['id']]);
}

header('Location: /backend/admin/portfolio.php');
exit;