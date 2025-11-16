<?php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../helpers.php';

require_login_or_fail();
$pdo = get_pdo();
$action = $_GET['action'] ?? ($_POST['action'] ?? 'list');

if ($action === 'list') {
    $stmt = $pdo->query("SELECT * FROM charters ORDER BY created_at DESC");
    ok($stmt->fetchAll());
}

if ($action === 'create') {
    $data = json_decode(file_get_contents('php://input'), true);
    $stmt = $pdo->prepare("INSERT INTO charters (project_name, sponsor, manager, scope, objectives, assumptions, constraints, risks, approval_by, approved_on, terms_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $data['project_name'], $data['sponsor'], $data['manager'], $data['scope'],
        $data['objectives'], $data['assumptions'], $data['constraints'], $data['risks'],
        $data['approval_by'], $data['approved_on'], $data['terms_id']
    ]);
    ok(['id' => $pdo->lastInsertId()]);
}

if ($action === 'update') {
    $data = json_decode(file_get_contents('php://input'), true);
    $id = (int)$_GET['id'];
    $stmt = $pdo->prepare("UPDATE charters SET project_name=?, sponsor=?, manager=?, scope=?, objectives=?, assumptions=?, constraints=?, risks=?, approval_by=?, approved_on=?, terms_id=? WHERE id=?");
    $stmt->execute([
        $data['project_name'], $data['sponsor'], $data['manager'], $data['scope'],
        $data['objectives'], $data['assumptions'], $data['constraints'], $data['risks'],
        $data['approval_by'], $data['approved_on'], $data['terms_id'], $id
    ]);
    ok(true);
}

if ($action === 'delete') {
    $id = (int)$_POST['id'];
    $pdo->prepare('DELETE FROM charters WHERE id=?')->execute([$id]);
    ok(true);
}

fail('Unknown action', 404);