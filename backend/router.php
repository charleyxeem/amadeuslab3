<?php
// backend/router.php
// Minimal router supporting ?r=module.action or /backend/api/{name}.php

require_once __DIR__ . '/config.php';

$r = $_GET['r'] ?? '';
if ($r) {
    [$module, $action] = array_pad(explode('.', $r, 2), 2, '');
    if ($module === 'api' && $action) {
        $path = __DIR__ . '/api/' . basename($action) . '.php';
        if (is_file($path)) { require $path; exit; }
    }
}

http_response_code(404);
header('Content-Type: text/plain');
echo 'Router: Not found';

