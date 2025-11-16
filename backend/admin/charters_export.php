<?php
require_once __DIR__ . '/../auth/guard.php';
require_once __DIR__ . '/../db.php';

$pdo = get_pdo();
$stmt = $pdo->query("SELECT c.id, c.project_name, c.sponsor, c.manager, c.approval_by, c.approved_on, c.created_at FROM charters c ORDER BY c.created_at DESC");
$rows = $stmt->fetchAll();

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="charters-'.date('Ymd-His').'.csv"');

$out = fopen('php://output', 'w');
fputcsv($out, ['ID','Project Name','Sponsor','Manager','Approved By','Approved On','Created At']);
foreach ($rows as $r) {
  fputcsv($out, [$r['id'],$r['project_name'],$r['sponsor'],$r['manager'],$r['approval_by'],$r['approved_on'],$r['created_at']]);
}
fclose($out);
exit;

