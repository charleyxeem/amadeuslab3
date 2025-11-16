<?php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../helpers.php';

$pdo = get_pdo();
$action = $_GET['action'] ?? ($_POST['action'] ?? 'list');

if ($action === 'list') {
    $stmt = $pdo->query("SELECT id, title, url, thumb FROM portfolio_items WHERE is_active = 1 ORDER BY id DESC");
    ok($stmt->fetchAll());
}

if ($action === 'create') {
    require_login_or_fail();
    $title = sanitize($_POST['title'] ?? '');
    $url = sanitize($_POST['url'] ?? '');
    [$okU, $thumbOrErr] = upload_image($_FILES['thumb'] ?? []);
    if (!$okU) fail($thumbOrErr);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $stmt = $pdo->prepare("INSERT INTO portfolio_items (title,url,thumb,is_active) VALUES (?,?,?,?)");
    $stmt->execute([$title, $url, $thumbOrErr, $is_active]);
    ok(['id' => (int)$pdo->lastInsertId()]);
}

if ($action === 'update') {
    require_login_or_fail();
    $id = (int)($_POST['id'] ?? 0);
    $title = sanitize($_POST['title'] ?? '');
    $url = sanitize($_POST['url'] ?? '');
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $thumbSql = '';
    $params = [$title, $url, $is_active, $id];
    if (!empty($_FILES['thumb']) && ($_FILES['thumb']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
        [$okU, $thumbOrErr] = upload_image($_FILES['thumb'] ?? []);
        if (!$okU) fail($thumbOrErr);
        $thumbSql = ', thumb = ?';
        $params = [$title, $url, $is_active, $thumbOrErr, $id];
    }
    $pdo->prepare("UPDATE portfolio_items SET title=?, url=?, is_active=? {$thumbSql} WHERE id=?")->execute($params);
    ok(true);
}

if ($action === 'delete') {
    require_login_or_fail();
    $id = (int)($_POST['id'] ?? 0);
    $pdo->prepare('DELETE FROM portfolio_items WHERE id=?')->execute([$id]);
    ok(true);
}

fail('Unknown action', 404);

