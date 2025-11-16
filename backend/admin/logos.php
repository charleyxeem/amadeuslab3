<?php
require_once __DIR__ . '/../auth/guard.php';
require_once __DIR__ . '/../db.php';

$kind = $_GET['kind'] ?? 'clients';
$title = $kind === 'expertise' ? 'Expertise Logos' : 'Clients Logos';
$table = $kind === 'expertise' ? 'expertise_logos' : 'client_logos';
$pdo = get_pdo();
$rows = $pdo->query("SELECT * FROM {$table} ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($title) ?></title>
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
      <h1><?= htmlspecialchars($title) ?></h1>
      <div>
        <a href="/backend/admin/logos_edit.php?kind=<?= urlencode($kind) ?>" class="btn-accent"><i data-feather="plus"></i>Add Logo</a>
      </div>
    </header>
    <main>
      <table>
        <thead>
          <tr>
            <th>Name</th>
            <th>Logo</th>
            <th>Active</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($rows as $r): ?>
          <tr>
            <td><?= htmlspecialchars($r['name']) ?></td>
            <td><img src="/uploads/logos/<?= htmlspecialchars($r['logo']) ?>" width="80"></td>
            <td><?= $r['is_active'] ? 'Yes' : 'No' ?></td>
            <td>
              <a href="/backend/admin/logos_edit.php?kind=<?= urlencode($kind) ?>&id=<?= (int)$r['id'] ?>"><i data-feather="edit-2"></i> Edit</a>
              <a href="#" onclick="if(confirm('Delete this logo?')) { submitDelete(<?= (int)$r['id'] ?>) } return false;"><i data-feather="trash"></i> Delete</a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <form id="del-form" method="post" action="/backend/api/logos.php?kind=<?= htmlspecialchars($kind) ?>&action=delete" style="display:none">
        <input type="hidden" name="id" id="del-id">
      </form>
    </main>
  </div>
  <script>
    function submitDelete(id){ document.getElementById('del-id').value = id; document.getElementById('del-form').submit(); }
  </script>
</body>
</html>

