<?php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../helpers.php';

require_login_or_fail();
$pdo = get_pdo();
$action = $_GET['action'] ?? ($_POST['action'] ?? 'list');

if ($action === 'list') {
    $stmt = $pdo->query("SELECT * FROM invoices ORDER BY issue_date DESC");
    ok($stmt->fetchAll());
}

if ($action === 'create') {
    $data = json_decode(file_get_contents('php://input'), true);
    $pdo->beginTransaction();
    $stmt = $pdo->prepare("INSERT INTO invoices (invoice_no, client_name, client_email, client_phone, issue_date, due_date, status, currency, notes, terms_id, payment_method_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $data['invoice_no'], $data['client_name'], $data['client_email'], $data['client_phone'],
        $data['issue_date'], $data['due_date'], $data['status'], $data['currency'],
        $data['notes'], $data['terms_id'], $data['payment_method_id']
    ]);
    $invoice_id = $pdo->lastInsertId();
    $stmt = $pdo->prepare("INSERT INTO invoice_items (invoice_id, item, qty, rate, tax_percent) VALUES (?, ?, ?, ?, ?)");
    foreach ($data['items'] as $item) {
        $stmt->execute([$invoice_id, $item['item'], $item['qty'], $item['rate'], $item['tax_percent']]);
    }
    $pdo->commit();
    ok(['id' => $invoice_id]);
}

if ($action === 'update') {
    $data = json_decode(file_get_contents('php://input'), true);
    $id = (int)$_GET['id'];
    $pdo->beginTransaction();
    $stmt = $pdo->prepare("UPDATE invoices SET invoice_no=?, client_name=?, client_email=?, client_phone=?, issue_date=?, due_date=?, status=?, currency=?, notes=?, terms_id=?, payment_method_id=? WHERE id=?");
    $stmt->execute([
        $data['invoice_no'], $data['client_name'], $data['client_email'], $data['client_phone'],
        $data['issue_date'], $data['due_date'], $data['status'], $data['currency'],
        $data['notes'], $data['terms_id'], $data['payment_method_id'], $id
    ]);
    $pdo->prepare("DELETE FROM invoice_items WHERE invoice_id=?")->execute([$id]);
    $stmt = $pdo->prepare("INSERT INTO invoice_items (invoice_id, item, qty, rate, tax_percent) VALUES (?, ?, ?, ?, ?)");
    foreach ($data['items'] as $item) {
        $stmt->execute([$id, $item['item'], $item['qty'], $item['rate'], $item['tax_percent']]);
    }
    $pdo->commit();
    ok(true);
}

if ($action === 'delete') {
    $id = (int)$_POST['id'];
    $pdo->prepare('DELETE FROM invoices WHERE id=?')->execute([$id]);
    ok(true);
}

fail('Unknown action', 404);