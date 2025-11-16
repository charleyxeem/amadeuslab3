<?php
require_once __DIR__ . '/../auth/guard.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password</title>
    <link rel="stylesheet" href="/assets/custom.css">
    <style>
        .form-card { max-width: 520px; }
    </style>
    </head>
<body class="admin-dashboard">
    <div class="sidebar">
        <h2>Admin</h2>
        <ul>
            <li><a href="/backend/admin/">Dashboard</a></li>
            <li><a href="/backend/admin/portfolio.php">Portfolio</a></li>
            <li><a href="/backend/admin/invoices.php">Invoices</a></li>
            <li><a href="/backend/admin/charters.php">Project Charters</a></li>
            <li><a href="/backend/admin/inquiries.php">Inquiries</a></li>
            <li><a href="/backend/admin/settings.php">Settings</a></li>
            <li><a href="/backend/admin/change_password.php">Change Password</a></li>
            <li><a href="/backend/auth/logout.php">Logout</a></li>
        </ul>
    </div>
    <div class="main-content">
        <header>
            <h1>Change Password</h1>
        </header>
        <main>
            <div class="contact-form form-card">
                <form id="pw-form">
                    <div class="form-group">
                        <label for="current_password">Current Password</label>
                        <input type="password" id="current_password" name="current_password" required>
                    </div>
                    <div class="form-group">
                        <label for="new_password">New Password</label>
                        <input type="password" id="new_password" name="new_password" required>
                    </div>
                    <div class="form-group">
                        <label for="confirm_password">Confirm New Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" required>
                    </div>
                    <button type="submit" class="btn-submit">Update Password</button>
                    <div id="pw-status"></div>
                </form>
            </div>
        </main>
    </div>
    <script>
        document.getElementById('pw-form').addEventListener('submit', async function(e) {
            e.preventDefault();
            const status = document.getElementById('pw-status');
            status.textContent = 'Updating...';
            try {
                const fd = new FormData(this);
                const res = await fetch('/backend/auth/change_password.php', { method: 'POST', body: fd });
                const data = await res.json();
                if (data && data.ok) {
                    status.innerHTML = '<span style="color:#0f0;">Password updated</span>';
                    this.reset();
                } else {
                    const msg = (data && (data.error || data.message)) || 'Update failed';
                    status.innerHTML = '<span style="color:#f55;">' + msg + '</span>';
                }
            } catch (err) {
                console.error(err);
                status.innerHTML = '<span style="color:#f55;">Unexpected error</span>';
            }
        });
    </script>
</body>
</html>

