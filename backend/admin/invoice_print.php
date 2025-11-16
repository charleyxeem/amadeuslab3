<?php
require_once __DIR__ . '/../auth/guard.php';
require_once __DIR__ . '/../db.php';

if (!isset($_GET['id'])) {
    die('Invoice ID is required.');
}

$pdo = get_pdo();
$stmt = $pdo->prepare("SELECT * FROM invoices WHERE id = ?");
$stmt->execute([$_GET['id']]);
$invoice = $stmt->fetch();

if (!$invoice) {
    die('Invoice not found.');
}

$itemsStmt = $pdo->prepare("SELECT * FROM invoice_items WHERE invoice_id = ?");
$itemsStmt->execute([$_GET['id']]);
$items = $itemsStmt->fetchAll();

$termsStmt = $pdo->prepare("SELECT * FROM terms WHERE id = ?");
$termsStmt->execute([$invoice['terms_id']]);
$terms = $termsStmt->fetch();

$paymentStmt = $pdo->prepare("SELECT * FROM payment_methods WHERE id = ?");
$paymentStmt->execute([$invoice['payment_method_id']]);
$paymentMethod = $paymentStmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice <?php echo htmlspecialchars($invoice['invoice_no']); ?></title>
    <script src="https://cdn.jsdelivr.net/npm/html2pdf.js@0.10.1/dist/html2pdf.bundle.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');
        body { font-family: 'Poppins', Arial, sans-serif; }
        .container { max-width: 800px; margin: auto; padding: 20px; }
        .header, .footer { text-align: center; margin-bottom: 20px; }
        .details { margin-bottom: 20px; }
        .details table { width: 100%; }
        .items table { width: 100%; border-collapse: collapse; }
        .items th, .items td { border: 1px solid #ccc; padding: 8px; }
        .totals { text-align: right; margin-top: 20px; }
        .export-toolbar { display: flex; gap: .5rem; justify-content: flex-end; margin: 10px auto; max-width: 800px; }
        .export-toolbar button { background: #ff9800; color: #101010; border: none; border-radius: 6px; padding: .5rem .75rem; cursor: pointer; }
        @media print { .export-toolbar { display: none !important; } }
    </style>
</head>
<body>
    <div class="export-toolbar">
        <button onclick="window.print()">Print</button>
        <button onclick="(function(){ const el=document.querySelector('.container'); html2pdf().from(el).save('invoice-<?php echo htmlspecialchars($invoice['invoice_no']); ?>.pdf'); })()">Download PDF</button>
    </div>
    <div class="container">
        <div class="header">
            <h1>Invoice</h1>
        </div>
        <div class="details">
            <table>
                <tr>
                    <td>
                        <strong>To:</strong><br>
                        <?php echo htmlspecialchars($invoice['client_name']); ?><br>
                        <?php echo htmlspecialchars($invoice['client_email']); ?><br>
                        <?php echo htmlspecialchars($invoice['client_phone']); ?>
                    </td>
                    <td style="text-align: right;">
                        <strong>Invoice #:</strong> <?php echo htmlspecialchars($invoice['invoice_no']); ?><br>
                        <strong>Issue Date:</strong> <?php echo htmlspecialchars($invoice['issue_date']); ?><br>
                        <strong>Due Date:</strong> <?php echo htmlspecialchars($invoice['due_date']); ?>
                    </td>
                </tr>
            </table>
        </div>
        <div class="items">
            <table>
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Qty</th>
                        <th>Rate</th>
                        <th>Tax (%)</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $subtotal = 0;
                    $taxtotal = 0;
                    foreach ($items as $item):
                        $rowTotal = $item['qty'] * $item['rate'];
                        $taxAmount = $rowTotal * ($item['tax_percent'] / 100);
                        $subtotal += $rowTotal;
                        $taxtotal += $taxAmount;
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['item']); ?></td>
                        <td><?php echo htmlspecialchars($item['qty']); ?></td>
                        <td><?php echo htmlspecialchars($item['rate']); ?></td>
                        <td><?php echo htmlspecialchars($item['tax_percent']); ?></td>
                        <td><?php echo number_format($rowTotal, 2); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="totals">
            <p><strong>Subtotal:</strong> <?php echo number_format($subtotal, 2); ?></p>
            <p><strong>Tax:</strong> <?php echo number_format($taxtotal, 2); ?></p>
            <p><strong>Total:</strong> <?php echo number_format($subtotal + $taxtotal, 2); ?></p>
        </div>
        <?php if ($terms): ?>
        <div class="footer">
            <h3>Terms & Conditions</h3>
            <p><?php echo nl2br(htmlspecialchars($terms['body'])); ?></p>
        </div>
        <?php endif; ?>
        <?php if ($paymentMethod): ?>
        <div class="footer">
            <h3>Payment Method</h3>
            <p><strong><?php echo htmlspecialchars($paymentMethod['label']); ?></strong></p>
            <p><?php echo nl2br(htmlspecialchars($paymentMethod['details'])); ?></p>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>
