<?php
// backend/helpers.php
require_once __DIR__ . '/config.php';

function respond_json($payload, int $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload);
    exit;
}

function ok($data = null) { respond_json(['ok' => true, 'data' => $data]); }
function fail($message, $status = 400) { respond_json(['ok' => false, 'error' => $message], $status); }

function is_post(): bool { return ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST'; }
function is_get(): bool { return ($_SERVER['REQUEST_METHOD'] ?? '') === 'GET'; }

function csrf_token(): string {
    if (empty($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(16));
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}

function csrf_check($token): bool {
    return hash_equals($_SESSION[CSRF_TOKEN_NAME] ?? '', (string)$token);
}

function require_csrf_or_fail() {
    $token = $_POST[CSRF_TOKEN_NAME] ?? $_GET[CSRF_TOKEN_NAME] ?? null;
    if (!$token || !csrf_check($token)) {
        fail('Invalid CSRF token', 403);
    }
}

function require_login_or_redirect() {
    if (empty($_SESSION[ADMIN_SESSION_KEY])) {
        header('Location: /backend/admin/login.php');
        exit;
    }
}

function require_login_or_fail() {
    if (empty($_SESSION[ADMIN_SESSION_KEY])) {
        fail('Unauthorized', 401);
    }
}

function sanitize($str) {
    return trim((string)$str);
}

function upload_image(array $file, array $options = []) {
    // Increase default upload size limit from 1MB to 5MB
    $maxSize = $options['max_size'] ?? (5 * 1024 * 1024); // 5MB
    $allowed = $options['allowed'] ?? [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif',
    ];
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return [false, 'Upload failed: error ' . ($file['error'] ?? 'unknown')];
    }
    if (($file['size'] ?? 0) > $maxSize) {
        return [false, 'File too large'];
    }
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    if (!isset($allowed[$mime])) {
        return [false, 'Invalid file type'];
    }
    $ext = $allowed[$mime];
    $basename = bin2hex(random_bytes(8)) . '.' . $ext;
    $targetDir = $options['dir'] ?? UPLOADS_DIR;
    if (!is_dir($targetDir)) @mkdir($targetDir, 0775, true);
    $dest = $targetDir . DIRECTORY_SEPARATOR . $basename;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        return [false, 'Failed to save file'];
    }
    // Return only the basename; views/builders can prefix with their folder
    return [true, $basename];
}

function generate_invoice_no(PDO $pdo): string {
    $year = date('Y');
    $prefix = 'INV-' . $year . '-';
    $stmt = $pdo->prepare("SELECT invoice_no FROM invoices WHERE invoice_no LIKE ? ORDER BY id DESC LIMIT 1");
    $stmt->execute([$prefix . '%']);
    $last = $stmt->fetchColumn();
    $n = 0;
    if ($last) {
        $parts = explode('-', $last);
        $n = (int)($parts[2] ?? 0);
    }
    $next = str_pad((string)($n + 1), 4, '0', STR_PAD_LEFT);
    return $prefix . $next;
}

function input_json() {
    $raw = file_get_contents('php://input') ?: '';
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}
