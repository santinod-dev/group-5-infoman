<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/bootstrap.php';
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$pageTitle = 'Sales';
$currentPage = 'sales';
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$editId = filter_var(
    trim((string) ($_GET['edit'] ?? '')),
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);
$editSale = null;
if ($editId !== false) {
    $editStmt = $pdo->prepare(
        'SELECT s.sale_id, s.inv_id, i.inv_prodname, s.quantity_sold,
                s.unit_price_at_sale, s.sale_date
         FROM sales s
         JOIN inventory i ON i.inv_id = s.inv_id
         WHERE s.sale_id = ?'
    );
    $editStmt->execute([$editId]);
    $editSale = $editStmt->fetch() ?: null;
    if (!$editSale && !$flash) {
        $flash = ['type' => 'warning', 'message' => 'Sale does not exist.'];
    }
}

$inventory = $pdo->query(
    'SELECT inv_id, inv_prodname, inv_qty, inv_unprice
     FROM inventory
     ORDER BY inv_prodname'
)->fetchAll();
$hasAvailableStock = count(array_filter(
    $inventory,
    static fn (array $item): bool => (int) $item['inv_qty'] > 0
)) > 0;

$rows = $pdo->query(
    'SELECT s.sale_id, s.inv_id, i.inv_prodname AS medicine_name, s.quantity_sold,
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
    <p class="muted">Record sales and keep inventory stock up to date.</p>
</section>

<?php if ($flash): ?>
    <div class="notice <?= $flash['type'] === 'success' ? 'notice-success' : 'notice-warning' ?>">
        <?= e($flash['message']) ?>
    </div>
<?php endif; ?>

<section class="panel">
    <h2><?= $editSale ? 'Edit sale #' . e($editSale['sale_id']) : 'Record a sale' ?></h2>
    <?php if ($editSale): ?>
        <p class="muted">Editing a sale adjusts its quantity and stock. The item, recorded price, and sale date stay unchanged.</p>
        <form action="../includes/sales.php" method="post" class="form-grid">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="sale_id" value="<?= e($editSale['sale_id']) ?>">
            <div class="form-field">
                <span class="field-label">Medicine</span>
                <p class="field-value"><?= e($editSale['inv_prodname']) ?> (<?= e($editSale['inv_id']) ?>)</p>
            </div>
            <div class="form-field">
                <span class="field-label">Recorded unit price</span>
                <p class="field-value">₱<?= e(number_format((float) $editSale['unit_price_at_sale'], 2)) ?></p>
            </div>
            <div class="form-field">
                <label for="quantity_sold">Quantity</label>
                <input type="number" id="quantity_sold" name="quantity_sold" min="1" step="1"
                       value="<?= e($editSale['quantity_sold']) ?>" required>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update sale</button>
                <a href="sales.php" class="btn">Cancel</a>
            </div>
        </form>
    <?php else: ?>
        <?php if (!$inventory): ?>
            <p class="muted">Add inventory before recording a sale.</p>
        <?php elseif (!$hasAvailableStock): ?>
            <p class="muted">No inventory is currently in stock. Adjust stock before recording a sale.</p>
        <?php else: ?>
            <form action="../includes/sales.php" method="post" class="form-grid">
                <input type="hidden" name="action" value="create">
                <div class="form-field">
                    <label for="inv_id">Medicine</label>
                    <select id="inv_id" name="inv_id" required>
                        <option value="">Select a medicine</option>
                        <?php foreach ($inventory as $item): ?>
                            <option value="<?= e($item['inv_id']) ?>" <?= (int) $item['inv_qty'] < 1 ? 'disabled' : '' ?>>
                                <?= e($item['inv_prodname']) ?> (<?= e($item['inv_id']) ?>)
                                — <?= e($item['inv_qty']) ?> in stock · ₱<?= e(number_format((float) $item['inv_unprice'], 2)) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-field">
                    <label for="quantity_sold">Quantity</label>
                    <input type="number" id="quantity_sold" name="quantity_sold" min="1" step="1" required>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Record sale</button>
                </div>
                <p class="form-help">The current medicine price is saved as the sale’s price snapshot.</p>
            </form>
        <?php endif; ?>
    <?php endif; ?>
</section>

<section class="panel">
    <h2>Sales history (<?= count($rows) ?>)</h2>
    <?php if (!$rows): ?>
        <p class="muted">No sales recorded yet.</p>
    <?php else: ?>
        <div class="table-wrap"><table>
            <thead>
                <tr><th>Sale ID</th><th>Medicine</th><th>Quantity</th><th>Unit price</th><th>Total</th><th>Date</th><th>Actions</th></tr>
            </thead>
            <tbody><?php foreach ($rows as $row): ?>
                <tr>
                    <td><?= e($row['sale_id']) ?></td>
                    <td><?= e($row['medicine_name']) ?></td>
                    <td><?= e($row['quantity_sold']) ?></td>
                    <td>₱<?= e(number_format((float) $row['unit_price_at_sale'], 2)) ?></td>
                    <td>₱<?= e(number_format((int) $row['quantity_sold'] * (float) $row['unit_price_at_sale'], 2)) ?></td>
                    <td><?= e($row['sale_date']) ?></td>
                    <td>
                        <div class="action-group">
                            <a href="sales.php?edit=<?= e($row['sale_id']) ?>" class="btn btn-sm">Edit quantity</a>
                            <form action="../includes/sales.php" method="post" class="inline-form"
                                  onsubmit="return confirm('Delete this sale and restore its stock?');">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="sale_id" value="<?= e($row['sale_id']) ?>">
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
