<?php
require_once __DIR__ . '/../auth/guard.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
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
            <h1>Dashboard</h1>
            <div>
                <a href="/backend/admin/invoices_export.php" class="btn-outline"><i data-feather="download"></i>Export Invoices CSV</a>
                <a href="/backend/admin/charters_export.php" class="btn-outline"><i data-feather="download"></i>Export Charters CSV</a>
            </div>
        </header>
        <main>
            <div class="stat-grid">
                <div class="stat">
                    <div class="label">Quick Actions</div>
                    <div style="margin-top:.5rem; display:flex; gap:.5rem; flex-wrap:wrap;">
                        <a href="/backend/admin/portfolio_edit.php" class="btn-accent"><i data-feather="plus"></i>Add Portfolio</a>
                        <a href="/backend/admin/invoice_edit.php" class="btn-accent"><i data-feather="plus"></i>New Invoice</a>
                        <a href="/backend/admin/charter_edit.php" class="btn-accent"><i data-feather="plus"></i>New Charter</a>
                    </div>
                </div>
            </div>
            <p>Welcome to the admin dashboard.</p>
        </main>
    </div>
</body>
</html>
