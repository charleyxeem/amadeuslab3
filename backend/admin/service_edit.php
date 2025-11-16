<?php
require_once __DIR__ . '/../auth/guard.php';
require_once __DIR__ . '/../db.php';

$pdo = get_pdo();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$row = null;
if ($id) {
  $stmt = $pdo->prepare('SELECT * FROM services WHERE id=?');
  $stmt->execute([$id]);
  $row = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $id ? 'Edit' : 'Add' ?> Service</title>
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
      <li><a href="/backend/admin/invoices.php"><i data-feather="file-text"></i>Invoices</a></li>
      <li><a href="/backend/admin/charters.php"><i data-feather="clipboard"></i>Project Charters</a></li>
      <li><a href="/backend/admin/inquiries.php"><i data-feather="mail"></i>Inquiries</a></li>
      <li><a href="/backend/admin/services.php" class="active"><i data-feather="grid"></i>Services</a></li>
      <li><a href="/backend/admin/logos.php?kind=clients"><i data-feather="users"></i>Clients Logos</a></li>
      <li><a href="/backend/admin/logos.php?kind=expertise"><i data-feather="cpu"></i>Expertise Logos</a></li>
      <li><a href="/backend/admin/settings.php"><i data-feather="settings"></i>Settings</a></li>
      <li><a href="/backend/admin/change_password.php"><i data-feather="lock"></i>Change Password</a></li>
      <li><a href="/backend/auth/logout.php"><i data-feather="log-out"></i>Logout</a></li>
    </ul>
  </div>
  <div class="main-content">
    <header>
      <h1><?= $id ? 'Edit' : 'Add' ?> Service</h1>
    </header>
    <main>
      <div class="contact-form form-card" style="max-width:720px;">
        <form method="post" enctype="multipart/form-data" action="/backend/api/services.php?action=<?= $id ? 'update' : 'create' ?>">
          <?php if ($id): ?><input type="hidden" name="id" value="<?= (int)$id ?>"><?php endif; ?>
          <div class="form-group">
            <label>Title</label>
            <input type="text" name="title" required value="<?= htmlspecialchars($row['title'] ?? '') ?>">
          </div>
          <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="5" required><?= htmlspecialchars($row['description'] ?? '') ?></textarea>
          </div>
          <div class="form-group">
            <label>GIF (1000KB max, gif/png/jpeg/webp)</label>
            <?php if (!empty($row['gif'])): ?>
              <p>Current: <img src="/uploads/services/<?= htmlspecialchars($row['gif']) ?>" width="120"></p>
            <?php endif; ?>
            <input type="file" name="gif" accept="image/*">
          </div>
          <div class="form-group">
            <label>Sort Order</label>
            <input type="number" name="sort_order" value="<?= (int)($row['sort_order'] ?? 0) ?>">
          </div>
          <div class="form-group">
            <label><input type="checkbox" name="is_active" <?= !isset($row['is_active']) || $row['is_active'] ? 'checked' : '' ?>> Active</label>
          </div>
          <button class="btn-accent" type="submit"><i data-feather="save"></i>Save</button>
        </form>
      </div>
    </main>
  </div>
</body>
</html>

