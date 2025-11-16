<?php
require_once __DIR__ . '/../auth/guard.php';
require_once __DIR__ . '/../db.php';

$pdo = get_pdo();
$invoice = [
    'id' => '',
    'invoice_no' => 'INV-' . date('Y') . '-',
    'client_name' => '',
    'client_email' => '',
    'client_phone' => '',
    'issue_date' => date('Y-m-d'),
    'due_date' => '',
    'status' => 'draft',
    'currency' => 'PKR',
    'notes' => '',
    'terms_id' => '',
    'payment_method_id' => '',
    'items' => [['item' => '', 'qty' => 1, 'rate' => 0, 'tax_percent' => 0]]
];

if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM invoices WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $invoice = $stmt->fetch();
    $itemsStmt = $pdo->prepare("SELECT * FROM invoice_items WHERE invoice_id = ?");
    $itemsStmt->execute([$_GET['id']]);
    $invoice['items'] = $itemsStmt->fetchAll();
}

$termsStmt = $pdo->query("SELECT id, name FROM terms WHERE type = 'invoice'");
$terms = $termsStmt->fetchAll();
$paymentsStmt = $pdo->query("SELECT id, label FROM payment_methods");
$paymentMethods = $paymentsStmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $invoice['id'] ? 'Edit' : 'Add'; ?> Invoice</title>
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
            <h1><?php echo $invoice['id'] ? 'Edit' : 'Add'; ?> Invoice</h1>
        </header>
        <main>
            <form id="invoice-form">
                <input type="hidden" name="id" value="<?php echo $invoice['id']; ?>">

                <div class="form-grid">
                    <div class="form-group">
                        <label for="invoice_no">Invoice #</label>
                        <input type="text" id="invoice_no" name="invoice_no" value="<?php echo htmlspecialchars($invoice['invoice_no']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status" name="status" required>
                            <option value="draft" <?php echo $invoice['status'] === 'draft' ? 'selected' : ''; ?>>Draft</option>
                            <option value="sent" <?php echo $invoice['status'] === 'sent' ? 'selected' : ''; ?>>Sent</option>
                            <option value="paid" <?php echo $invoice['status'] === 'paid' ? 'selected' : ''; ?>>Paid</option>
                            <option value="void" <?php echo $invoice['status'] === 'void' ? 'selected' : ''; ?>>Void</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="issue_date">Issue Date</label>
                        <input type="date" id="issue_date" name="issue_date" value="<?php echo htmlspecialchars($invoice['issue_date']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="due_date">Due Date</label>
                        <input type="date" id="due_date" name="due_date" value="<?php echo htmlspecialchars($invoice['due_date']); ?>">
                    </div>
                </div>

                <h3>Client Info</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="client_name">Name</label>
                        <input type="text" id="client_name" name="client_name" value="<?php echo htmlspecialchars($invoice['client_name']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="client_email">Email</label>
                        <input type="email" id="client_email" name="client_email" value="<?php echo htmlspecialchars($invoice['client_email']); ?>">
                    </div>
                    <div class="form-group">
                        <label for="client_phone">Phone</label>
                        <input type="tel" id="client_phone" name="client_phone" value="<?php echo htmlspecialchars($invoice['client_phone']); ?>">
                    </div>
                </div>

                <h3>Items</h3>
                <table id="invoice-items">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Qty</th>
                            <th>Rate</th>
                            <th>Tax (%)</th>
                            <th>Total</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($invoice['items'] as $index => $item): ?>
                        <tr class="item-row">
                            <td><input type="text" name="items[<?php echo $index; ?>][item]" value="<?php echo htmlspecialchars($item['item']); ?>" required></td>
                            <td><input type="number" name="items[<?php echo $index; ?>][qty]" value="<?php echo htmlspecialchars($item['qty']); ?>" class="item-qty" required></td>
                            <td><input type="number" name="items[<?php echo $index; ?>][rate]" value="<?php echo htmlspecialchars($item['rate']); ?>" class="item-rate" required></td>
                            <td><input type="number" name="items[<?php echo $index; ?>][tax_percent]" value="<?php echo htmlspecialchars($item['tax_percent']); ?>" class="item-tax"></td>
                            <td class="item-total">0.00</td>
                            <td><button type="button" class="btn-delete-item">X</button></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <button type="button" id="btn-add-item" class="btn-submit">Add Item</button>

                <h3>Totals</h3>
                <div class="totals">
                    <p>Subtotal: <span id="subtotal">0.00</span></p>
                    <p>Tax: <span id="taxtotal">0.00</span></p>
                    <p>Total: <span id="grandtotal">0.00</span></p>
                </div>

                <h3>Settings</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="terms_id">Terms</label>
                        <select id="terms_id" name="terms_id">
                            <option value="">None</option>
                            <?php foreach ($terms as $term): ?>
                            <option value="<?php echo $term['id']; ?>" <?php echo (int)$invoice['terms_id'] === (int)$term['id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($term['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="payment_method_id">Payment Method</label>
                        <select id="payment_method_id" name="payment_method_id">
                            <option value="">None</option>
                            <?php foreach ($paymentMethods as $method): ?>
                            <option value="<?php echo $method['id']; ?>" <?php echo (int)$invoice['payment_method_id'] === (int)$method['id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($method['label']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="notes">Notes</label>
                    <textarea id="notes" name="notes" rows="5"><?php echo htmlspecialchars($invoice['notes']); ?></textarea>
                </div>

                <button type="submit" class="btn-submit">Save</button>
                <div id="form-status"></div>
            </form>
        </main>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const itemsTable = document.getElementById('invoice-items').querySelector('tbody');
            const btnAddItem = document.getElementById('btn-add-item');
            const form = document.getElementById('invoice-form');

            const calculateTotals = () => {
                let subtotal = 0;
                let taxtotal = 0;
                itemsTable.querySelectorAll('.item-row').forEach(row => {
                    const qty = parseFloat(row.querySelector('.item-qty').value) || 0;
                    const rate = parseFloat(row.querySelector('.item-rate').value) || 0;
                    const taxPercent = parseFloat(row.querySelector('.item-tax').value) || 0;
                    const rowTotal = qty * rate;
                    const taxAmount = rowTotal * (taxPercent / 100);
                    subtotal += rowTotal;
                    taxtotal += taxAmount;
                    row.querySelector('.item-total').textContent = rowTotal.toFixed(2);
                });
                document.getElementById('subtotal').textContent = subtotal.toFixed(2);
                document.getElementById('taxtotal').textContent = taxtotal.toFixed(2);
                document.getElementById('grandtotal').textContent = (subtotal + taxtotal).toFixed(2);
            };

            const updateRowIndices = () => {
                itemsTable.querySelectorAll('.item-row').forEach((row, index) => {
                    row.querySelectorAll('input').forEach(input => {
                        input.name = input.name.replace(/\[\d+\]/, `[${index}]`);
                    });
                });
            };

            itemsTable.addEventListener('input', e => {
                if (e.target.matches('.item-qty, .item-rate, .item-tax')) {
                    calculateTotals();
                }
            });

            itemsTable.addEventListener('click', e => {
                if (e.target.matches('.btn-delete-item')) {
                    e.target.closest('.item-row').remove();
                    updateRowIndices();
                    calculateTotals();
                }
            });

            btnAddItem.addEventListener('click', () => {
                const newIndex = itemsTable.rows.length;
                const newRow = document.createElement('tr');
                newRow.className = 'item-row';
                newRow.innerHTML = `
                    <td><input type="text" name="items[${newIndex}][item]" required></td>
                    <td><input type="number" name="items[${newIndex}][qty]" value="1" class="item-qty" required></td>
                    <td><input type="number" name="items[${newIndex}][rate]" value="0" class="item-rate" required></td>
                    <td><input type="number" name="items[${newIndex}][tax_percent]" value="0" class="item-tax"></td>
                    <td class="item-total">0.00</td>
                    <td><button type="button" class="btn-delete-item">X</button></td>
                `;
                itemsTable.appendChild(newRow);
            });

            form.addEventListener('submit', e => {
                e.preventDefault();
                const statusDiv = document.getElementById('form-status');
                statusDiv.innerHTML = 'Saving...';

                const formData = new FormData(form);
                const data = {};
                formData.forEach((value, key) => {
                    // Handle nested items array
                    const matches = key.match(/items\[(\d+)\]\[(\w+)\]/);
                    if (matches) {
                        const [, index, field] = matches;
                        if (!data.items) data.items = [];
                        if (!data.items[index]) data.items[index] = {};
                        data.items[index][field] = value;
                    } else {
                        data[key] = value;
                    }
                });

                const action = data.id ? 'update' : 'create';
                const id = data.id;

                fetch(`/backend/api/invoices.php?action=${action}${id ? '&id=' + id : ''}`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                })
                .then(response => response.json())
                .then(result => {
                    if (result && result.ok) {
                        window.location.href = '/backend/admin/invoices.php';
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

            calculateTotals();
        });
    </script>
</body>
</html>
