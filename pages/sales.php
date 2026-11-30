<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/bootstrap.php';
$pageTitle = 'Sales';
$currentPage = 'sales';
$rows = $pdo->query(
    'SELECT s.sale_id, i.inv_prodname AS medicine_name, s.quantity_sold,
            s.unit_price_at_sale, s.sale_date
     FROM sales s
     JOIN inventory i ON i.inv_id = s.inv_id
     ORDER BY s.sale_date DESC, s.sale_id DESC'
)->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<section class="page-heading">
    <p class="eyebrow">MODULE 04</p>
    <h1>Sales</h1>
    <p class="muted">· Implement sales CRUD, foreign-key validation, and stock deduction here.</p>
</section>
<section class="panel">
    <h2>Sales history</h2>
    <?php if (!$rows): ?>
        <p class="muted">No sales recorded yet.</p>
    <?php else: ?>
        <div class="table-wrap"><table>
            <thead><tr><th>Sale ID</th><th>Medicine</th><th>Quantity</th><th>Unit price</th><th>Date</th></tr></thead>
            <tbody><?php foreach ($rows as $row): ?>
                <tr>
                    <td><?= e($row['sale_id']) ?></td>
                    <td><?= e($row['medicine_name']) ?></td>
                    <td><?= e($row['quantity_sold']) ?></td>
                    <td>₱<?= e(number_format((float)$row['unit_price_at_sale'], 2)) ?></td>
                    <td><?= e($row['sale_date']) ?></td>
                </tr>
            <?php endforeach; ?></tbody>
        </table></div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
