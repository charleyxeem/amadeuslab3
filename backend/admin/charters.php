<?php
require_once __DIR__ . '/../auth/guard.php';
require_once __DIR__ . '/../db.php';

$pdo = get_pdo();
$stmt = $pdo->query("SELECT * FROM charters ORDER BY created_at DESC");
$charters = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Project Charters</title>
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
            <h1>Manage Project Charters</h1>
            <div>
              <a href="/backend/admin/charters_export.php" class="btn-outline"><i data-feather="download"></i>Export CSV</a>
              <a href="/backend/admin/charter_edit.php" class="btn-accent"><i data-feather="plus"></i>Add New Charter</a>
            </div>
        </header>
        <main>
            <table>
                <thead>
                    <tr>
                        <th>Project Name</th>
                        <th>Sponsor</th>
                        <th>Manager</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($charters as $charter): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($charter['project_name']); ?></td>
                        <td><?php echo htmlspecialchars($charter['sponsor']); ?></td>
                        <td><?php echo htmlspecialchars($charter['manager']); ?></td>
                        <td><?php echo $charter['created_at']; ?></td>
                        <td>
                            <a href="/backend/admin/charter_edit.php?id=<?php echo $charter['id']; ?>">Edit</a>
                            <a href="/backend/admin/charter_delete.php?id=<?php echo $charter['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
                            <a href="/backend/admin/charter_print.php?id=<?php echo $charter['id']; ?>" target="_blank">Print</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </main>
    </div>
</body>
</html>
