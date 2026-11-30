<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/bootstrap.php';
$pageTitle = 'Medicines';
$currentPage = 'medicines';
$rows = $pdo->query(
    'SELECT i.inv_code, i.inv_prodname, c.category_name, s.supplier_name,
            i.inv_tag, i.inv_exp, i.inv_unprice, i.inv_qty
     FROM inventory i
     JOIN categories c ON c.category_id = i.category_id
     JOIN suppliers s ON s.supplier_id = i.supplier_id
     ORDER BY i.inv_prodname'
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
                    <td><?= e($row['inv_code']) ?></td>
                    <td><?= e($row['inv_prodname']) ?></td>
                    <td><?= e($row['category_name']) ?></td>
                    <td><?= e($row['supplier_name']) ?></td>
                    <td><?= e($row['inv_tag']) ?></td>
                    <td><?= e($row['inv_exp']) ?></td>
                    <td>₱<?= e(number_format((float)$row['inv_unprice'], 2)) ?></td>
                    <td><?= e($row['inv_qty']) ?></td>
                </tr>
            <?php endforeach; ?></tbody>
        </table></div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
