<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$pageTitle   = 'Suppliers';
$currentPage = 'suppliers';

// Retrieve and clear flash notification
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

// Check if editing an existing supplier
$editId       = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT);
$editSupplier = null;
if ($editId && $editId > 0) {
    $editStmt = $pdo->prepare('SELECT supplier_id, supplier_name, contact_number FROM suppliers WHERE supplier_id = ?');
    $editStmt->execute([$editId]);
    $editSupplier = $editStmt->fetch() ?: null;
    if (!$editSupplier && !$flash) {
        $flash = [
            'type'    => 'warning',
            'message' => 'Warning: Requested supplier record does not exist.',
        ];
    }
}

// Fetch all registered suppliers along with linked inventory count
$rows = $pdo->query(
    'SELECT s.supplier_id, s.supplier_name, s.contact_number, COUNT(i.inv_id) AS item_count
     FROM suppliers s
     LEFT JOIN inventory i ON s.supplier_id = i.supplier_id
     GROUP BY s.supplier_id, s.supplier_name, s.contact_number
     ORDER BY s.supplier_id ASC'
)->fetchAll();

require __DIR__ . '/../includes/header.php';
?>

<style>
    .supplier-form { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px; align-items: end; }
    .form-field { display: flex; flex-direction: column; gap: 6px; }
    .form-field label { font-size: 13px; font-weight: 700; color: #374151; }
    .form-field input { padding: 10px 12px; border: 1px solid #cfd5dc; border-radius: 6px; font-size: 14px; }
    .btn { padding: 10px 14px; border: 1px solid #cbd2d9; border-radius: 6px; font-size: 13px; font-weight: 700; cursor: pointer; text-decoration: none; display: inline-block; background: #fff; color: #222831; }
    .btn-primary { background: #172554; border-color: #172554; color: #fff; }
    .btn-danger { background: #fee2e2; border-color: #fecaca; color: #991b1b; }
    .btn-sm { padding: 6px 10px; font-size: 12px; }
    .notice-success { background: #dcfce7; color: #166534; }
    .action-group { display: flex; gap: 6px; align-items: center; }
</style>

<section class="page-heading">
    <p class="eyebrow">MODULE 03</p>
    <h1>Suppliers</h1>
    <p class="muted">Manage pharmaceutical suppliers, contact details, and inventory supply links.</p>
</section>

<?php if ($flash): ?>
    <div class="notice <?= $flash['type'] === 'success' ? 'notice-success' : 'notice-warning' ?>">
        <?= e($flash['message']) ?>
    </div>
<?php endif; ?>

<section class="panel">
    <h2><?= $editSupplier ? 'Edit supplier #' . e($editSupplier['supplier_id']) : 'Add new supplier' ?></h2>

    <form action="../actions/suppliers.php" method="post" class="supplier-form" novalidate>
        <input type="hidden" name="action" value="<?= $editSupplier ? 'update' : 'create' ?>">
        <?php if ($editSupplier): ?>
            <input type="hidden" name="supplier_id" value="<?= e($editSupplier['supplier_id']) ?>">
        <?php endif; ?>

        <div class="form-field">
            <label for="supplier_name">Supplier Name *</label>
            <input
                type="text"
                id="supplier_name"
                name="supplier_name"
                maxlength="100"
                placeholder="e.g., Unilab Distribution"
                value="<?= e($editSupplier['supplier_name'] ?? '') ?>"
                required
            >
        </div>

        <div class="form-field">
            <label for="contact_number">Contact Number *</label>
            <input
                type="text"
                id="contact_number"
                name="contact_number"
                maxlength="20"
                placeholder="e.g., 09171234567"
                value="<?= e($editSupplier['contact_number'] ?? '') ?>"
                required
            >
        </div>

        <div class="action-group">
            <button type="submit" class="btn btn-primary">
                <?= $editSupplier ? 'Update Supplier' : 'Add Supplier' ?>
            </button>
            <?php if ($editSupplier): ?>
                <a href="suppliers.php" class="btn">Cancel</a>
            <?php endif; ?>
        </div>
    </form>
</section>

<section class="panel">
    <h2>Registered suppliers (<?= count($rows) ?>)</h2>

    <?php if (!$rows): ?>
        <p class="muted">No suppliers found. Run the seed script or add supplier records above.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Supplier Name</th>
                        <th>Contact Number</th>
                        <th>Linked Medicines</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <td><?= e($row['supplier_id']) ?></td>
                            <td><?= e($row['supplier_name']) ?></td>
                            <td><?= e($row['contact_number']) ?></td>
                            <td><?= e($row['item_count']) ?> item(s)</td>
                            <td>
                                <div class="action-group">
                                    <a href="suppliers.php?edit=<?= e($row['supplier_id']) ?>" class="btn btn-sm">Edit</a>

                                    <form action="../actions/suppliers.php" method="post" style="margin:0;">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="supplier_id" value="<?= e($row['supplier_id']) ?>">
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
