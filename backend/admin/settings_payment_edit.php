<?php
require_once __DIR__ . '/../auth/guard.php';
require_once __DIR__ . '/../db.php';

$pdo = get_pdo();
$method = [
    'id' => '',
    'label' => '',
    'details' => '',
    'is_default' => 0
];

if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM payment_methods WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $method = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $method['id'] ? 'Edit' : 'Add'; ?> Payment Method</title>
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
            <h1><?php echo $method['id'] ? 'Edit' : 'Add'; ?> Payment Method</h1>
        </header>
        <main>
            <form id="payment-form">
                <input type="hidden" name="id" value="<?php echo $method['id']; ?>">
                <div class="form-group">
                    <label for="label">Label</label>
                    <input type="text" id="label" name="label" value="<?php echo htmlspecialchars($method['label']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="details">Details</label>
                    <textarea id="details" name="details" rows="5"><?php echo htmlspecialchars($method['details']); ?></textarea>
                </div>
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="is_default" <?php echo $method['is_default'] ? 'checked' : ''; ?>>
                        Default
                    </label>
                </div>
                <button type="submit" class="btn-submit">Save</button>
                <div id="form-status"></div>
            </form>
        </main>
    </div>
    <script>
        document.getElementById('payment-form').addEventListener('submit', function(e) {
            e.preventDefault();
            const statusDiv = document.getElementById('form-status');
            statusDiv.innerHTML = 'Saving...';

            const formData = new FormData(this);
            const data = Object.fromEntries(formData.entries());
            data.is_default = data.is_default ? 1 : 0;

            const action = data.id ? 'update' : 'create';
            const id = data.id;
            delete data.id;

            fetch(`/backend/api/settings.php?entity=payment_methods&action=${action}${id ? '&id=' + id : ''}`, {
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
