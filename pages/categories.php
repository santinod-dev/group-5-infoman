<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/bootstrap.php';
$pageTitle = 'Categories';
$currentPage = 'categories';
$rows = $pdo->query('SELECT category_id, category_name FROM categories ORDER BY category_name')->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<section class="page-heading">
    <p class="eyebrow">MODULE 01</p>
    <h1>Categories</h1>
    <p class="muted"></p>
</section>
<section class="panel">
    <h2>Existing categories</h2>
    <?php if (!$rows): ?>
        <p class="muted">No categories found. Run the seed script or add category records.</p>
    <?php else: ?>
        <div class="table-wrap"><table>
            <thead><tr><th>ID</th><th>Category name</th></tr></thead>
            <tbody><?php foreach ($rows as $row): ?>
                <tr><td><?= e($row['category_id']) ?></td><td><?= e($row['category_name']) ?></td></tr>
            <?php endforeach; ?></tbody>
        </table></div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
