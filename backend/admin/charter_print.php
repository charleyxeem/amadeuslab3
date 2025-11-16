<?php
require_once __DIR__ . '/../auth/guard.php';
require_once __DIR__ . '/../db.php';

if (!isset($_GET['id'])) {
    die('Charter ID is required.');
}

$pdo = get_pdo();
$stmt = $pdo->prepare("SELECT * FROM charters WHERE id = ?");
$stmt->execute([$_GET['id']]);
$charter = $stmt->fetch();

if (!$charter) {
    die('Charter not found.');
}

$termsStmt = $pdo->prepare("SELECT * FROM terms WHERE id = ?");
$termsStmt->execute([$charter['terms_id']]);
$terms = $termsStmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Project Charter: <?php echo htmlspecialchars($charter['project_name']); ?></title>
    <script src="https://cdn.jsdelivr.net/npm/html2pdf.js@0.10.1/dist/html2pdf.bundle.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');
        body { font-family: 'Poppins', Arial, sans-serif; }
        .container { max-width: 800px; margin: auto; padding: 20px; }
        h1, h2 { border-bottom: 1px solid #ccc; padding-bottom: 10px; }
        .section { margin-bottom: 20px; }
        .export-toolbar { display: flex; gap: .5rem; justify-content: flex-end; margin: 10px auto; max-width: 800px; }
        .export-toolbar button { background: #ff9800; color: #101010; border: none; border-radius: 6px; padding: .5rem .75rem; cursor: pointer; }
        @media print { .export-toolbar { display: none !important; } }
    </style>
</head>
<body>
    <div class="export-toolbar">
        <button onclick="window.print()">Print</button>
        <button onclick="(function(){ const el=document.querySelector('.container'); html2pdf().from(el).save('charter-<?php echo (int)$_GET['id']; ?>.pdf'); })()">Download PDF</button>
    </div>
    <div class="container">
        <h1>Project Charter: <?php echo htmlspecialchars($charter['project_name']); ?></h1>

        <div class="section">
            <h2>Project Details</h2>
            <p><strong>Sponsor:</strong> <?php echo htmlspecialchars($charter['sponsor']); ?></p>
            <p><strong>Manager:</strong> <?php echo htmlspecialchars($charter['manager']); ?></p>
        </div>

        <div class="section">
            <h2>Scope</h2>
            <p><?php echo nl2br(htmlspecialchars($charter['scope'])); ?></p>
        </div>

        <div class="section">
            <h2>Objectives</h2>
            <p><?php echo nl2br(htmlspecialchars($charter['objectives'])); ?></p>
        </div>

        <div class="section">
            <h2>Assumptions</h2>
            <p><?php echo nl2br(htmlspecialchars($charter['assumptions'])); ?></p>
        </div>

        <div class="section">
            <h2>Constraints</h2>
            <p><?php echo nl2br(htmlspecialchars($charter['constraints'])); ?></p>
        </div>

        <div class="section">
            <h2>Risks</h2>
            <p><?php echo nl2br(htmlspecialchars($charter['risks'])); ?></p>
        </div>

        <div class="section">
            <h2>Approvals</h2>
            <p><strong>Approved By:</strong> <?php echo htmlspecialchars($charter['approval_by']); ?></p>
            <p><strong>Approved On:</strong> <?php echo htmlspecialchars($charter['approved_on']); ?></p>
        </div>

        <?php if ($terms): ?>
        <div class="section">
            <h2>Terms & Conditions</h2>
            <p><?php echo nl2br(htmlspecialchars($terms['body'])); ?></p>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>
