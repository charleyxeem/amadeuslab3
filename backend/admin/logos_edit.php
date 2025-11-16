<?php
require_once __DIR__ . '/../auth/guard.php';
require_once __DIR__ . '/../db.php';

$kind = $_GET['kind'] ?? 'clients';
$title = $kind === 'expertise' ? 'Expertise Logos' : 'Clients Logos';
$table = $kind === 'expertise' ? 'expertise_logos' : 'client_logos';

$pdo = get_pdo();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$row = null;
if ($id) {
  $stmt = $pdo->prepare("SELECT * FROM {$table} WHERE id=?");
  $stmt->execute([$id]);
  $row = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $id ? 'Edit' : 'Add' ?> Logo · <?= htmlspecialchars($title) ?></title>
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
      <li><a href="/backend/admin/services.php"><i data-feather="grid"></i>Services</a></li>
      <li><a href="/backend/admin/logos.php?kind=clients" class="<?= $kind==='clients'?'active':'' ?>"><i data-feather="users"></i>Clients Logos</a></li>
      <li><a href="/backend/admin/logos.php?kind=expertise" class="<?= $kind==='expertise'?'active':'' ?>"><i data-feather="cpu"></i>Expertise Logos</a></li>
      <li><a href="/backend/admin/settings.php"><i data-feather="settings"></i>Settings</a></li>
      <li><a href="/backend/admin/change_password.php"><i data-feather="lock"></i>Change Password</a></li>
      <li><a href="/backend/auth/logout.php"><i data-feather="log-out"></i>Logout</a></li>
    </ul>
  </div>
  <div class="main-content">
    <header>
      <h1><?= $id ? 'Edit' : 'Add' ?> Logo · <?= htmlspecialchars($title) ?></h1>
    </header>
    <main>
      <div class="contact-form form-card" style="max-width:720px;">
        <form method="post" enctype="multipart/form-data" action="/backend/api/logos.php?kind=<?= htmlspecialchars($kind) ?>&action=<?= $id ? 'update' : 'create' ?>">
          <?php if ($id): ?><input type="hidden" name="id" value="<?= (int)$id ?>"><?php endif; ?>
          <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" required value="<?= htmlspecialchars($row['name'] ?? '') ?>">
          </div>
          <div class="form-group">
            <label>Logo (100x100 suggested)</label>
            <?php if (!empty($row['logo'])): ?>
              <p>Current: <img src="/uploads/logos/<?= htmlspecialchars($row['logo']) ?>" width="100"></p>
            <?php endif; ?>
            <input type="file" name="logo" accept="image/*">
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

