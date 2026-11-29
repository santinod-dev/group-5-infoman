<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/bootstrap.php';
$pageTitle = 'Suppliers';
$currentPage = 'suppliers';
$rows = $pdo->query('SELECT supplier_id, supplier_name, contact_number FROM suppliers ORDER BY supplier_name')->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<section class="page-heading">
    <p class="eyebrow">MODULE 03</p>
    <h1>Suppliers</h1>
    <p class="muted"></p>
</section>
<section class="panel">
    <h2>Registered suppliers</h2>
    <?php if (!$rows): ?>
        <p class="muted">No suppliers found. Run the seed script or add supplier records.</p>
    <?php else: ?>
        <div class="table-wrap"><table>
            <thead><tr><th>ID</th><th>Supplier name</th><th>Contact number</th></tr></thead>
            <tbody><?php foreach ($rows as $row): ?>
                <tr><td><?= e($row['supplier_id']) ?></td><td><?= e($row['supplier_name']) ?></td><td><?= e($row['contact_number']) ?></td></tr>
            <?php endforeach; ?></tbody>
        </table></div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
