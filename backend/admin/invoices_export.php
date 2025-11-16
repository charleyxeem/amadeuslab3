<?php
require_once __DIR__ . '/../auth/guard.php';
require_once __DIR__ . '/../db.php';

$pdo = get_pdo();
$stmt = $pdo->query("SELECT i.id, i.invoice_no, i.client_name, i.client_email, i.client_phone, i.issue_date, i.due_date, i.status, i.currency, i.notes FROM invoices i ORDER BY i.issue_date DESC");
$rows = $stmt->fetchAll();

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="invoices-'.date('Ymd-His').'.csv"');

$out = fopen('php://output', 'w');
fputcsv($out, ['ID','Invoice #','Client Name','Client Email','Client Phone','Issue Date','Due Date','Status','Currency','Notes']);
foreach ($rows as $r) {
  fputcsv($out, [$r['id'],$r['invoice_no'],$r['client_name'],$r['client_email'],$r['client_phone'],$r['issue_date'],$r['due_date'],$r['status'],$r['currency'],$r['notes']]);
}
fclose($out);
exit;

