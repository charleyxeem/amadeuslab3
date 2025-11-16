<?php
require_once __DIR__ . '/../auth/guard.php';
require_once __DIR__ . '/../db.php';

$pdo = get_pdo();
$termsStmt = $pdo->query("SELECT * FROM terms ORDER BY type, name");
$terms = $termsStmt->fetchAll();
$paymentsStmt = $pdo->query("SELECT * FROM payment_methods ORDER BY label");
$paymentMethods = $paymentsStmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings</title>
    <link rel="stylesheet" href="/assets/custom.css">
    <script src="https://unpkg.com/feather-icons"></script>
    <script src="/assets/admin.js" defer></script>
</head>
<body class="admin-dashboard">
    <div class="sidebar">
        <h2>Admin</h2>
        <ul>
            <li><a href="/backend/admin/"><i data-feather="home"></i>Dashboard</a></li>
            <li><a href="/backend/admin/portfolio.php"><i data-feather="image"></i>Portfolio</a></li>
            <li><a href="/backend/admin/services.php"><i data-feather="grid"></i>Services</a></li>
            <li><a href="/backend/admin/logos.php?kind=clients"><i data-feather="users"></i>Clients Logos</a></li>
            <li><a href="/backend/admin/logos.php?kind=expertise"><i data-feather="cpu"></i>Expertise Logos</a></li>
            <li><a href="/backend/admin/invoices.php"><i data-feather="file-text"></i>Invoices</a></li>
            <li><a href="/backend/admin/charters.php"><i data-feather="clipboard"></i>Project Charters</a></li>
            <li><a href="/backend/admin/inquiries.php"><i data-feather="mail"></i>Inquiries</a></li>
            <li><a href="/backend/admin/settings.php"><i data-feather="settings"></i>Settings</a></li>
            <li><a href="/backend/admin/change_password.php"><i data-feather="lock"></i>Change Password</a></li>
            <li><a href="/backend/auth/logout.php"><i data-feather="log-out"></i>Logout</a></li>
        </ul>
    </div>
    <div class="main-content">
        <header>
            <h1>Settings</h1>
        </header>
        <main>
            <h2>Terms & Conditions</h2>
            <a href="/backend/admin/settings_terms_edit.php" class="btn-submit">Add New Terms</a>
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Default</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($terms as $term): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($term['name']); ?></td>
                        <td><?php echo htmlspecialchars($term['type']); ?></td>
                        <td><?php echo $term['is_default'] ? 'Yes' : 'No'; ?></td>
                        <td>
                            <a href="/backend/admin/settings_terms_edit.php?id=<?php echo $term['id']; ?>">Edit</a>
                            <a href="/backend/admin/settings_terms_delete.php?id=<?php echo $term['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <h2 style="margin-top: 2rem;">Payment Methods</h2>
            <a href="/backend/admin/settings_payment_edit.php" class="btn-submit">Add New Payment Method</a>
            <table>
                <thead>
                    <tr>
                        <th>Label</th>
                        <th>Default</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($paymentMethods as $method): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($method['label']); ?></td>
                        <td><?php echo $method['is_default'] ? 'Yes' : 'No'; ?></td>
                        <td>
                            <a href="/backend/admin/settings_payment_edit.php?id=<?php echo $method['id']; ?>">Edit</a>
                            <a href="/backend/admin/settings_payment_delete.php?id=<?php echo $method['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </main>
    </div>
</body>
</html>
