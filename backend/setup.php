<?php
// Database credentials
define('DB_HOST', 'localhost');
define('DB_NAME', 'u475333659_db');
define('DB_USER', 'u475333659_user');
define('DB_PASS', '123456');
define('DB_CHARSET', 'utf8mb4');

// Admin credentials
define('ADMIN_EMAIL', 'admin@example.com');
define('ADMIN_PASSWORD', 'password');

try {
    // Now connect as the new user to the specific database
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);

    // Execute schema
    $schemaSql = file_get_contents(__DIR__ . '/schema.sql');
    $pdo->exec($schemaSql);
    echo "Schema imported successfully.\n";

    // Seed admin user
    $passwordHash = password_hash(ADMIN_PASSWORD, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO admins (name, email, password_hash) VALUES ('Admin', ?, ?)");
    $stmt->execute([ADMIN_EMAIL, $passwordHash]);
    echo "Admin user seeded successfully.\n";

} catch (PDOException $e) {
    die("Database setup failed: " . $e->getMessage());
}