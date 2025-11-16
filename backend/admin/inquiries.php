<?php
require_once __DIR__ . '/../auth/guard.php';
require_once __DIR__ . '/../db.php';

$pdo = get_pdo();
$countryFilter = $_GET['country'] ?? '';
$sql = "SELECT * FROM inquiries";
$params = [];
if ($countryFilter) {
    $sql .= " WHERE country_code = ?";
    $params[] = $countryFilter;
}
$sql .= " ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$inquiries = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Inquiries</title>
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
            <h1>View Inquiries</h1>
            <form>
                <select name="country" onchange="this.form.submit()">
                    <option value="">All Countries</option>
                    <option value="PK" <?php echo $countryFilter === 'PK' ? 'selected' : ''; ?>>Pakistan</option>
                    <option value="AU" <?php echo $countryFilter === 'AU' ? 'selected' : ''; ?>>Australia</option>
                    <option value="AE" <?php echo $countryFilter === 'AE' ? 'selected' : ''; ?>>UAE</option>
                    <option value="UK" <?php echo $countryFilter === 'UK' ? 'selected' : ''; ?>>UK</option>
                </select>
            </form>
        </header>
        <main>
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Country</th>
                        <th>Message</th>
                        <th>Received At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($inquiries as $inquiry): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($inquiry['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($inquiry['email']); ?></td>
                        <td><?php echo htmlspecialchars($inquiry['phone']); ?></td>
                        <td><?php echo htmlspecialchars($inquiry['country_code']); ?></td>
                        <td><?php echo nl2br(htmlspecialchars($inquiry['message'])); ?></td>
                        <td><?php echo $inquiry['created_at']; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </main>
    </div>
</body>
</html>
