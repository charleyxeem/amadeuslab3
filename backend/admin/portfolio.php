<?php
require_once __DIR__ . '/../auth/guard.php';
require_once __DIR__ . '/../db.php';

$pdo = get_pdo();
$stmt = $pdo->query("SELECT * FROM portfolio_items ORDER BY created_at DESC");
$items = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Portfolio</title>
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
            <h1>Manage Portfolio</h1>
            <a href="/backend/admin/portfolio_edit.php" class="btn-submit">Add New Item</a>
        </header>
        <main>
            <table>
                <thead>
                    <tr>
                        <th>Thumb</th>
                        <th>Title</th>
                        <th>URL</th>
                        <th>Status</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                    <tr>
                        <?php
                            $thumb = (string)($item['thumb'] ?? '');
                            $thumbUrl = (strpos($thumb, '/') !== false) ? ('/' . ltrim($thumb, '/')) : ('/uploads/portfolio/' . $thumb);
                        ?>
                        <td><img src="<?php echo htmlspecialchars($thumbUrl); ?>" width="100"></td>
                        <td><?php echo htmlspecialchars($item['title']); ?></td>
                        <td><?php echo htmlspecialchars($item['url']); ?></td>
                        <td><?php echo $item['is_active'] ? 'Active' : 'Inactive'; ?></td>
                        <td><?php echo $item['created_at']; ?></td>
                        <td>
                            <a href="/backend/admin/portfolio_edit.php?id=<?php echo $item['id']; ?>">Edit</a>
                            <a href="/backend/admin/portfolio_delete.php?id=<?php echo $item['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </main>
    </div>
</body>
</html>
