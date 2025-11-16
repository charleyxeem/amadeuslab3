<?php
require_once __DIR__ . '/../auth/guard.php';
require_once __DIR__ . '/../db.php';

$pdo = get_pdo();
$stmt = $pdo->query("SELECT * FROM invoices ORDER BY issue_date DESC");
$invoices = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Invoices</title>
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
            <h1>Manage Invoices</h1>
            <div>
              <a href="/backend/admin/invoices_export.php" class="btn-outline"><i data-feather="download"></i>Export CSV</a>
              <a href="/backend/admin/invoice_edit.php" class="btn-accent"><i data-feather="plus"></i>Add New Invoice</a>
            </div>
        </header>
        <main>
            <table>
                <thead>
                    <tr>
                        <th>Invoice #</th>
                        <th>Client Name</th>
                        <th>Issue Date</th>
                        <th>Due Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($invoices as $invoice): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($invoice['invoice_no']); ?></td>
                        <td><?php echo htmlspecialchars($invoice['client_name']); ?></td>
                        <td><?php echo htmlspecialchars($invoice['issue_date']); ?></td>
                        <td><?php echo htmlspecialchars($invoice['due_date']); ?></td>
                        <td><?php echo htmlspecialchars($invoice['status']); ?></td>
                        <td>
                            <a href="/backend/admin/invoice_edit.php?id=<?php echo $invoice['id']; ?>">Edit</a>
                            <a href="/backend/admin/invoice_delete.php?id=<?php echo $invoice['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
                            <a href="/backend/admin/invoice_print.php?id=<?php echo $invoice['id']; ?>" target="_blank">Print</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </main>
    </div>
</body>
</html>
