<?php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../helpers.php';

$pdo = get_pdo();
$action = $_GET['action'] ?? ($_POST['action'] ?? 'list');

if ($action === 'list') {
    // Public list for Services page
    $stmt = $pdo->query("SELECT id, title, description, gif, is_active, sort_order FROM services WHERE is_active = 1 ORDER BY sort_order, id");
    ok($stmt->fetchAll());
}

// Admin only operations
require_login_or_fail();

if ($action === 'create') {
    $title = sanitize($_POST['title'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $sort_order = (int)($_POST['sort_order'] ?? 0);

    $gifName = null;
    if (!empty($_FILES['gif']) && ($_FILES['gif']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
        [$okU, $res] = upload_image($_FILES['gif'], ['dir' => PUBLIC_PATH . '/uploads/services']);
        if (!$okU) fail($res);
        $gifName = $res;
    }
    $stmt = $pdo->prepare("INSERT INTO services (title, description, gif, is_active, sort_order) VALUES (?,?,?,?,?)");
    $stmt->execute([$title, $description, $gifName, $is_active, $sort_order]);
    ok(['id' => (int)$pdo->lastInsertId()]);
}

if ($action === 'update') {
    $id = (int)($_POST['id'] ?? 0);
    $title = sanitize($_POST['title'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $sort_order = (int)($_POST['sort_order'] ?? 0);

    $gifSql = '';
    $params = [$title, $description, $is_active, $sort_order, $id];
    if (!empty($_FILES['gif']) && ($_FILES['gif']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
        [$okU, $res] = upload_image($_FILES['gif'], ['dir' => PUBLIC_PATH . '/uploads/services']);
        if (!$okU) fail($res);
        $gifSql = ', gif = ?';
        $params = [$title, $description, $is_active, $sort_order, $res, $id];
    }
    $pdo->prepare("UPDATE services SET title=?, description=?, is_active=?, sort_order=? {$gifSql} WHERE id=?")->execute($params);
    ok(true);
}

if ($action === 'delete') {
    $id = (int)($_POST['id'] ?? 0);
    $pdo->prepare('DELETE FROM services WHERE id=?')->execute([$id]);
    ok(true);
}

fail('Unknown action', 404);

