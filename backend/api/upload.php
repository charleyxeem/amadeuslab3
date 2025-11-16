<?php
require_once __DIR__ . '/../helpers.php';
require_once __DIR__ . '/../config.php';

require_login_or_fail();

if (!isset($_FILES['file'])) {
    fail('No file uploaded');
}
[$okU, $pathOrErr] = upload_image($_FILES['file']);
if (!$okU) fail($pathOrErr);
ok(['path' => $pathOrErr]);

