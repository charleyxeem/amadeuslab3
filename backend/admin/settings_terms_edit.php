<?php
require_once __DIR__ . '/../auth/guard.php';
require_once __DIR__ . '/../db.php';

$pdo = get_pdo();
$term = [
    'id' => '',
    'name' => '',
    'type' => 'invoice',
    'body' => '',
    'is_default' => 0
];

if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM terms WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $term = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $term['id'] ? 'Edit' : 'Add'; ?> Terms</title>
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
            <h1><?php echo $term['id'] ? 'Edit' : 'Add'; ?> Terms</h1>
        </header>
        <main>
            <form id="terms-form">
                <input type="hidden" name="id" value="<?php echo $term['id']; ?>">
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($term['name']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="type">Type</label>
                    <select id="type" name="type" required>
                        <option value="invoice" <?php echo $term['type'] === 'invoice' ? 'selected' : ''; ?>>Invoice</option>
                        <option value="charter" <?php echo $term['type'] === 'charter' ? 'selected' : ''; ?>>Charter</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="body">Body</label>
                    <textarea id="body" name="body" rows="10" required><?php echo htmlspecialchars($term['body']); ?></textarea>
                </div>
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="is_default" <?php echo $term['is_default'] ? 'checked' : ''; ?>>
                        Default
                    </label>
                </div>
                <button type="submit" class="btn-submit">Save</button>
                <div id="form-status"></div>
            </form>
        </main>
    </div>
    <script>
        document.getElementById('terms-form').addEventListener('submit', function(e) {
            e.preventDefault();
            const statusDiv = document.getElementById('form-status');
            statusDiv.innerHTML = 'Saving...';

            const formData = new FormData(this);
            const data = Object.fromEntries(formData.entries());
            data.is_default = data.is_default ? 1 : 0;

            const action = data.id ? 'update' : 'create';
            const id = data.id;
            delete data.id;

            fetch(`/backend/api/settings.php?entity=terms&action=${action}${id ? '&id=' + id : ''}`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            })
            .then(response => response.json())
            .then(result => {
                if (result && result.ok) {
                    window.location.href = '/backend/admin/settings.php';
                } else {
                    const msg = (result && (result.error || result.message)) || 'Save failed';
                    statusDiv.innerHTML = `<p style=\"color: red;\">${msg}</p>`;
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
