<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/bootstrap.php';
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$pageTitle = 'Categories';
$currentPage = 'categories';
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$editId = filter_var(
    trim((string) ($_GET['edit'] ?? '')),
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);
$editCategory = null;
if ($editId !== false) {
    $editStmt = $pdo->prepare('SELECT category_id, category_name FROM categories WHERE category_id = ?');
    $editStmt->execute([$editId]);
    $editCategory = $editStmt->fetch() ?: null;
    if (!$editCategory && !$flash) {
        $flash = ['type' => 'warning', 'message' => 'Category does not exist.'];
    }
}

$rows = $pdo->query('SELECT category_id, category_name FROM categories ORDER BY category_name')->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<section class="page-heading">
    <p class="eyebrow">MODULE 01</p>
    <h1>Categories</h1>
</section>

<?php if ($flash): ?>
    <div class="notice <?= $flash['type'] === 'success' ? 'notice-success' : 'notice-warning' ?>">
        <?= e($flash['message']) ?>
    </div>
<?php endif; ?>

<section class="panel">
    <h2><?= $editCategory ? 'Edit category #' . e($editCategory['category_id']) : 'Add category' ?></h2>
    <form action="../includes/categories.php" method="post">
        <input type="hidden" name="action" value="<?= $editCategory ? 'update' : 'create' ?>">
        <?php if ($editCategory): ?>
            <input type="hidden" name="category_id" value="<?= e($editCategory['category_id']) ?>">
        <?php endif; ?>
        <label for="category_name">Category name</label>
        <input type="text" id="category_name" name="category_name" maxlength="50"
               value="<?= e($editCategory['category_name'] ?? '') ?>" required>
        <button type="submit"><?= $editCategory ? 'Update category' : 'Add category' ?></button>
        <?php if ($editCategory): ?>
            <a href="categories.php">Cancel</a>
        <?php endif; ?>
    </form>
</section>

<section class="panel">
    <h2>Existing categories (<?= count($rows) ?>)</h2>
    <?php if (!$rows): ?>
        <p class="muted">No categories found. Add a category above to get started.</p>
    <?php else: ?>
        <div class="table-wrap"><table>
            <thead><tr><th>ID</th><th>Category name</th><th>Actions</th></tr></thead>
            <tbody><?php foreach ($rows as $row): ?>
                <tr>
                    <td><?= e($row['category_id']) ?></td>
                    <td><?= e($row['category_name']) ?></td>
                    <td>
                        <a href="categories.php?edit=<?= e($row['category_id']) ?>">Edit</a>
                        <form action="../includes/categories.php" method="post" style="display:inline;"
                              onsubmit="return confirm('Delete this category?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="category_id" value="<?= e($row['category_id']) ?>">
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?></tbody>
        </table></div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
