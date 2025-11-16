<?php
require_once __DIR__ . '/../auth/guard.php';
require_once __DIR__ . '/../db.php';

$pdo = get_pdo();
$charter = [
    'id' => '',
    'project_name' => '',
    'sponsor' => '',
    'manager' => '',
    'scope' => '',
    'objectives' => '',
    'assumptions' => '',
    'constraints' => '',
    'risks' => '',
    'approval_by' => '',
    'approved_on' => '',
    'terms_id' => ''
];

if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM charters WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $charter = $stmt->fetch();
}

$termsStmt = $pdo->query("SELECT id, name FROM terms WHERE type = 'charter'");
$terms = $termsStmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $charter['id'] ? 'Edit' : 'Add'; ?> Project Charter</title>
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
            <h1><?php echo $charter['id'] ? 'Edit' : 'Add'; ?> Project Charter</h1>
        </header>
        <main>
            <form id="charter-form">
                <input type="hidden" name="id" value="<?php echo $charter['id']; ?>">
                <div class="form-group">
                    <label for="project_name">Project Name</label>
                    <input type="text" id="project_name" name="project_name" value="<?php echo htmlspecialchars($charter['project_name']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="sponsor">Sponsor</label>
                    <input type="text" id="sponsor" name="sponsor" value="<?php echo htmlspecialchars($charter['sponsor']); ?>">
                </div>
                <div class="form-group">
                    <label for="manager">Manager</label>
                    <input type="text" id="manager" name="manager" value="<?php echo htmlspecialchars($charter['manager']); ?>">
                </div>
                <div class="form-group">
                    <label for="scope">Scope</label>
                    <textarea id="scope" name="scope" rows="5"><?php echo htmlspecialchars($charter['scope']); ?></textarea>
                </div>
                <div class="form-group">
                    <label for="objectives">Objectives</label>
                    <textarea id="objectives" name="objectives" rows="5"><?php echo htmlspecialchars($charter['objectives']); ?></textarea>
                </div>
                <div class="form-group">
                    <label for="assumptions">Assumptions</label>
                    <textarea id="assumptions" name="assumptions" rows="5"><?php echo htmlspecialchars($charter['assumptions']); ?></textarea>
                </div>
                <div class="form-group">
                    <label for="constraints">Constraints</label>
                    <textarea id="constraints" name="constraints" rows="5"><?php echo htmlspecialchars($charter['constraints']); ?></textarea>
                </div>
                <div class="form-group">
                    <label for="risks">Risks</label>
                    <textarea id="risks" name="risks" rows="5"><?php echo htmlspecialchars($charter['risks']); ?></textarea>
                </div>
                <div class="form-group">
                    <label for="approval_by">Approval By</label>
                    <input type="text" id="approval_by" name="approval_by" value="<?php echo htmlspecialchars($charter['approval_by']); ?>">
                </div>
                <div class="form-group">
                    <label for="approved_on">Approved On</label>
                    <input type="date" id="approved_on" name="approved_on" value="<?php echo htmlspecialchars($charter['approved_on']); ?>">
                </div>
                <div class="form-group">
                    <label for="terms_id">Terms</label>
                    <select id="terms_id" name="terms_id">
                        <option value="">None</option>
                        <?php foreach ($terms as $term): ?>
                        <option value="<?php echo $term['id']; ?>" <?php echo (int)$charter['terms_id'] === (int)$term['id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($term['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn-submit">Save</button>
                <div id="form-status"></div>
            </form>
        </main>
    </div>
    <script>
        document.getElementById('charter-form').addEventListener('submit', function(e) {
            e.preventDefault();
            const statusDiv = document.getElementById('form-status');
            statusDiv.innerHTML = 'Saving...';

            const formData = new FormData(this);
            const data = Object.fromEntries(formData.entries());

            const action = data.id ? 'update' : 'create';
            const id = data.id;

            fetch(`/backend/api/charters.php?action=${action}${id ? '&id=' + id : ''}`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            })
            .then(response => response.json())
            .then(result => {
                if (result && result.ok) {
                    window.location.href = '/backend/admin/charters.php';
                } else {
                    const msg = (result && (result.error || result.message)) || 'Save failed';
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
