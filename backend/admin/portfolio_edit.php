<?php
require_once __DIR__ . '/../auth/guard.php';
require_once __DIR__ . '/../db.php';

$pdo = get_pdo();
$item = [
    'id' => '',
    'title' => '',
    'url' => '',
    'is_active' => 1
];

if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM portfolio_items WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $item = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $item['id'] ? 'Edit' : 'Add'; ?> Portfolio Item</title>
    <link rel="stylesheet" href="/assets/custom.css">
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
            <li><a href="/backend/auth/logout.php">Logout</a></li>
        </ul>
    </div>
    <div class="main-content">
        <header>
            <h1><?php echo $item['id'] ? 'Edit' : 'Add'; ?> Portfolio Item</h1>
        </header>
        <main>
            <form id="portfolio-form" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                <input type="hidden" name="action" value="<?php echo $item['id'] ? 'update' : 'create'; ?>">
                <div class="form-group">
                    <label for="title">Title</label>
                    <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($item['title']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="url">URL</label>
                    <input type="url" id="url" name="url" value="<?php echo htmlspecialchars($item['url']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="thumb">Thumbnail (JPG, PNG, WEBP, max 1MB)</label>
                    <input type="file" id="thumb" name="thumb" accept=".jpg,.jpeg,.png,.webp">
                </div>
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="is_active" <?php echo $item['is_active'] ? 'checked' : ''; ?>>
                        Active
                    </label>
                </div>
                <button type="submit" class="btn-submit">Save</button>
                <div id="form-status"></div>
            </form>
        </main>
    </div>
    <script>
        document.getElementById('portfolio-form').addEventListener('submit', function(e) {
            e.preventDefault();
            const statusDiv = document.getElementById('form-status');
            statusDiv.innerHTML = 'Saving...';

            const formData = new FormData(this);

            fetch('/backend/api/portfolio.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data && data.ok) {
                    window.location.href = '/backend/admin/portfolio.php';
                } else {
                    const msg = (data && (data.error || data.message)) || 'Save failed';
                    statusDiv.innerHTML = `<p style="color: red;">${msg}</p>`;
                }
            })
            .catch(error => {
                console.error('Save error:', error);
                statusDiv.innerHTML = '<p style="color: red;">An unexpected error occurred.</p>';
            });
        });
    </script>
</body>
</html>
