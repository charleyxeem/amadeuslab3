<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../helpers.php';

// Redirect to admin login if not authenticated
require_login_or_redirect();
