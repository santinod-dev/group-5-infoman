<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/bootstrap.php';
$pageTitle = 'Medicines';
$currentPage = 'medicines';
$rows = $pdo->query(
    'SELECT m.medicine_id, m.medicine_name, c.category_name, s.supplier_name,
            m.batch_number, m.expiry_date, m.unit_price, m.stock_quantity
     FROM medicines m
     JOIN categories c ON c.category_id = m.category_id
     JOIN suppliers s ON s.supplier_id = m.supplier_id
     ORDER BY m.medicine_name'
)->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<section class="page-heading">
    <p class="eyebrow">MODULE 02</p>
    <h1>Medicines</h1>
    <p class="muted"> Implement medicine CRUD, search, and inventory validation in this module.</p>
</section>
<section class="panel">
    <h2>Medicine inventory</h2>
    <?php if (!$rows): ?>
        <p class="muted">No medicines found. Run the seed script or add medicine records.</p>
    <?php else: ?>
        <div class="table-wrap"><table>
            <thead><tr><th>ID</th><th>Medicine</th><th>Category</th><th>Supplier</th><th>Batch</th><th>Expiry</th><th>Price</th><th>Stock</th></tr></thead>
            <tbody><?php foreach ($rows as $row): ?>
                <tr>
                    <td><?= e($row['medicine_id']) ?></td>
                    <td><?= e($row['medicine_name']) ?></td>
                    <td><?= e($row['category_name']) ?></td>
                    <td><?= e($row['supplier_name']) ?></td>
                    <td><?= e($row['batch_number']) ?></td>
                    <td><?= e($row['expiry_date']) ?></td>
                    <td>₱<?= e(number_format((float)$row['unit_price'], 2)) ?></td>
                    <td><?= e($row['stock_quantity']) ?></td>
                </tr>
            <?php endforeach; ?></tbody>
        </table></div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
