<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/bootstrap.php';
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
$pageTitle   = 'Medicines';
$currentPage = 'medicines';

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$categories = $pdo->query('SELECT category_id, category_name FROM categories ORDER BY category_name')->fetchAll();
$suppliers  = $pdo->query('SELECT supplier_id, supplier_name FROM suppliers ORDER BY supplier_name')->fetchAll();

$editId       = (string) ($_GET['edit'] ?? '');
$editMedicine = null;
if(preg_match('/^[0-9]{5}$/', $editId)) {
    $editStmt = $pdo->prepare(
        'SELECT inv_id, inv_prodname, inv_tag, inv_exp, inv_unprice, inv_qty, category_id, supplier_id
         FROM inventory WHERE inv_id = ?'
    );
    $editStmt->execute([$editId]);
    $editMedicine = $editStmt->fetch() ?: null;
    if (!$editMedicine && !$flash) {
        $flash = [
            'type'    => 'warning',
            'message' => 'WARNING: The record does not exist.',
        ];
    }
}
$rows = $pdo->query(
    'SELECT i.inv_id, i.inv_prodname, c.category_name, s.supplier_name,
            i.inv_tag, i.inv_exp, i.inv_unprice, i.inv_qty
     FROM inventory i
     JOIN categories c ON c.category_id = i.category_id
     JOIN suppliers s ON s.supplier_id = i.supplier_id
     ORDER BY i.inv_id'
)->fetchAll();
require __DIR__ . '/../includes/header.php';
?>

<section class="page-heading">
    <p class="eyebrow">MODULE 02</p>
    <h1>Medicines</h1>
</section>

<?php if ($flash): ?>
    <div class="notice <?= $flash['type'] === 'success' ? 'notice-success' : 'notice-warning' ?>">
        <?= e($flash['message']) ?>
    </div>
<?php endif; ?>

<section class="panel">
    <h2><?= $editMedicine ? 'Edit medicine #' . e($editMedicine['inv_id']) : 'Add new medicine' ?></h2>

    <form action="../includes/medicines.php" method="post" class="med-form" novalidate>
        <input type="hidden" name="action" value="<?= $editMedicine ? 'update' : 'create' ?>">

        <div class="form-field">
            <label for="inv_id">Inventory ID (5, e.g., '00000')</label>
            <input type="text" id="inv_id" name="inv_id" maxlength="5" placeholder="e.g., 00006"
                   value="<?= e($editMedicine['inv_id'] ?? '') ?>"
                   <?= $editMedicine ? 'readonly' : '' ?> required>
        </div>

        <div class="form-field">
            <label for="inv_prodname">Inventory Name</label>
            <input type="text" id="inv_prodname" name="inv_prodname" maxlength="100" placeholder="e.g., Paracetamol 500mg"
                   value="<?= e($editMedicine['inv_prodname'] ?? '') ?>" required>
        </div>

        <div class="form-field">
            <label for="inv_tag">Tag</label>
            <input type="text" id="inv_tag" name="inv_tag" maxlength="7" placeholder="e.g., PA-1234"
                   value="<?= e($editMedicine['inv_tag'] ?? '') ?>" required>
        </div>

        <div class="form-field">
            <label for="inv_exp">Expiration Date</label>
            <input type="date" id="inv_exp" name="inv_exp" min="2026-12-01" max="2031-12-31"
                   value="<?= e($editMedicine['inv_exp'] ?? '') ?>" required>
        </div>

        <div class="form-field">
            <label for="inv_unprice">Unit Price</label>
            <input type="text" id="inv_unprice" name="inv_unprice" placeholder="e.g., 5.00"
                   value="<?= e($editMedicine['inv_unprice'] ?? '') ?>" required>
        </div>

        <div class="form-field">
            <label for="inv_qty">Quantity</label>
            <input type="text" id="inv_qty" name="inv_qty" placeholder="e.g., 100"
                   value="<?= e($editMedicine['inv_qty'] ?? '') ?>" required>
        </div>

        <div class="form-field">
            <label for="category_id">Category</label>
            <select id="category_id" name="category_id" required>
                <option value="">-- Select --</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= e($c['category_id']) ?>"
                        <?= ((string) ($editMedicine['category_id'] ?? '') === (string) $c['category_id']) ? 'selected' : '' ?>>
                        <?= e($c['category_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-field">
            <label for="supplier_id">Supplier</label>
            <select id="supplier_id" name="supplier_id" required>
                <option value="">-- Select --</option>
                <?php foreach ($suppliers as $s): ?>
                    <option value="<?= e($s['supplier_id']) ?>"
                        <?= ((string) ($editMedicine['supplier_id'] ?? '') === (string) $s['supplier_id']) ? 'selected' : '' ?>>
                        <?= e($s['supplier_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="action-group">
            <button type="submit" class="btn btn-primary">
                <?= $editMedicine ? 'Update Medicine' : 'Add Medicine' ?>
            </button>
            <?php if ($editMedicine): ?>
                <a href="medicines.php" class="btn">Cancel</a>
            <?php endif; ?>
        </div>
    </form>
</section>

<section class="panel">
    <h2>Medicine Inventory (<?= count($rows) ?>)</h2>
    <?php if (!$rows): ?>
        <p class="muted">No medicines found. Run the seed script or add medicine records above.</p>
    <?php else: ?>
        <div class="table-wrap"><table>
            <thead><tr><th>ID</th><th>Medicine</th><th>Category</th><th>Supplier</th><th>Batch</th><th>Expiry</th><th>Price</th><th>Stock</th><th>Adjust Stock</th><th>Actions</th></tr></thead>
            <tbody><?php foreach ($rows as $row): ?>
                <tr>
                    <td><?= e($row['inv_id']) ?></td>
                    <td><?= e($row['inv_prodname']) ?></td>
                    <td><?= e($row['category_name']) ?></td>
                    <td><?= e($row['supplier_name']) ?></td>
                    <td><?= e($row['inv_tag']) ?></td>
                    <td><?= e($row['inv_exp']) ?></td>
                    <td>₱<?= e(number_format((float)$row['inv_unprice'], 2)) ?></td>
                    <td><?= e($row['inv_qty']) ?></td>
                    <td>
                        <form action="../includes/medicines.php" method="post" class="action-group" style="margin:0;">
                            <input type="hidden" name="action" value="stock">
                            <input type="hidden" name="inv_id" value="<?= e($row['inv_id']) ?>">
                            <input type="text" name="change" class="stock-input" placeholder="+10 / -5">
                            <button type="submit" class="btn btn-sm">Apply</button>
                        </form>
                    </td>
                    <td>
                        <div class="action-group">
                            <a href="medicines.php?edit=<?= e($row['inv_id']) ?>" class="btn btn-sm">Edit</a>
                            <form action="../includes/medicines.php" method="post" style="margin:0;"
                                  onsubmit="return confirm('Delete this medicine?');">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="inv_id" value="<?= e($row['inv_id']) ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?></tbody>
        </table></div>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
