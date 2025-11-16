<?php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../helpers.php';

require_login_or_fail();
$pdo = get_pdo();
$entity = $_GET['entity'] ?? '';
$action = $_GET['action'] ?? ($_POST['action'] ?? 'list');

if ($entity === 'terms') {
    if ($action === 'list') {
        $stmt = $pdo->query("SELECT * FROM terms ORDER BY type, name");
        ok($stmt->fetchAll());
    }
    if ($action === 'create') {
        $data = json_decode(file_get_contents('php://input'), true);
        $stmt = $pdo->prepare("INSERT INTO terms (name, type, body, is_default) VALUES (?, ?, ?, ?)");
        $stmt->execute([$data['name'], $data['type'], $data['body'], $data['is_default']]);
        ok(['id' => $pdo->lastInsertId()]);
    }
    if ($action === 'update') {
        $data = json_decode(file_get_contents('php://input'), true);
        $id = (int)$_GET['id'];
        $stmt = $pdo->prepare("UPDATE terms SET name=?, type=?, body=?, is_default=? WHERE id=?");
        $stmt->execute([$data['name'], $data['type'], $data['body'], $data['is_default'], $id]);
        ok(true);
    }
    if ($action === 'delete') {
        $id = (int)$_POST['id'];
        $pdo->prepare('DELETE FROM terms WHERE id=?')->execute([$id]);
        ok(true);
    }
}

if ($entity === 'payment_methods') {
    if ($action === 'list') {
        $stmt = $pdo->query("SELECT * FROM payment_methods ORDER BY label");
        ok($stmt->fetchAll());
    }
    if ($action === 'create') {
        $data = json_decode(file_get_contents('php://input'), true);
        $stmt = $pdo->prepare("INSERT INTO payment_methods (label, details, is_default) VALUES (?, ?, ?)");
        $stmt->execute([$data['label'], $data['details'], $data['is_default']]);
        ok(['id' => $pdo->lastInsertId()]);
    }
    if ($action === 'update') {
        $data = json_decode(file_get_contents('php://input'), true);
        $id = (int)$_GET['id'];
        $stmt = $pdo->prepare("UPDATE payment_methods SET label=?, details=?, is_default=? WHERE id=?");
        $stmt->execute([$data['label'], $data['details'], $data['is_default'], $id]);
        ok(true);
    }
    if ($action === 'delete') {
        $id = (int)$_POST['id'];
        $pdo->prepare('DELETE FROM payment_methods WHERE id=?')->execute([$id]);
        ok(true);
    }
}

fail('Unknown entity or action', 404);