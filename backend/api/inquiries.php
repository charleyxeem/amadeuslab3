<?php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../helpers.php';

$pdo = get_pdo();
$action = $_GET['action'] ?? ($_POST['action'] ?? null);

if ($action === 'create') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $country = sanitize($_POST['country'] ?? '');
    $message = sanitize($_POST['message'] ?? '');

    if (empty($name) || empty($email) || empty($country) || empty($message)) {
        fail('All fields are required.');
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        fail('Invalid email format.');
    }

    $stmt = $pdo->prepare("INSERT INTO inquiries (full_name, email, phone, country_code, message) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$name, $email, $phone, $country, $message]);

    ok(['id' => $pdo->lastInsertId()]);
}

fail('Unknown action', 404);