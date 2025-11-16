<?php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../helpers.php';

$pdo = get_pdo();
$kind = $_GET['kind'] ?? '';
$table = $kind === 'expertise' ? 'expertise_logos' : 'client_logos';
$action = $_GET['action'] ?? ($_POST['action'] ?? 'list');

if ($action === 'list') {
    $stmt = $pdo->query("SELECT id, name, logo, is_active FROM {$table} WHERE is_active = 1 ORDER BY id DESC");
    $rows = $stmt->fetchAll();
    // Build full URLs
    foreach ($rows as &$r) {
        $r['url'] = '/uploads/logos/' . $r['logo'];
    }
    ok($rows);
}

// Admin-only ops
require_login_or_fail();

if ($action === 'create') {
    $name = sanitize($_POST['name'] ?? '');
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    [$okU, $res] = upload_image($_FILES['logo'] ?? [], ['dir' => PUBLIC_PATH . '/uploads/logos']);
    if (!$okU) fail($res);
    $stmt = $pdo->prepare("INSERT INTO {$table} (name, logo, is_active) VALUES (?,?,?)");
    $stmt->execute([$name, $res, $is_active]);
    ok(['id' => (int)$pdo->lastInsertId()]);
}

if ($action === 'update') {
    $id = (int)($_POST['id'] ?? 0);
    $name = sanitize($_POST['name'] ?? '');
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $logoSql = '';
    $params = [$name, $is_active, $id];
    if (!empty($_FILES['logo']) && ($_FILES['logo']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
        [$okU, $res] = upload_image($_FILES['logo'] ?? [], ['dir' => PUBLIC_PATH . '/uploads/logos']);
        if (!$okU) fail($res);
        $logoSql = ', logo = ?';
        $params = [$name, $is_active, $res, $id];
    }
    $pdo->prepare("UPDATE {$table} SET name=?, is_active=? {$logoSql} WHERE id=?")->execute($params);
    ok(true);
}

if ($action === 'delete') {
    $id = (int)($_POST['id'] ?? 0);
    $pdo->prepare("DELETE FROM {$table} WHERE id=?")->execute([$id]);
    ok(true);
}

fail('Unknown action', 404);

