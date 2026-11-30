<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Dashboard';
$currentPage = 'dashboard';

$counts = [];
foreach (['inventory', 'categories', 'suppliers', 'sales'] as $table) {
    // Table names are from this fixed allowlist, not user input.
    $counts[$table] = (int) $pdo->query("SELECT COUNT(*) FROM `$table`")->fetchColumn();
}

require __DIR__ . '/includes/header.php';
?>
<section class="page-heading">
    <p class="eyebrow">OVERVIEW</p>
    <h1>Dashboard</h1>
    <p class="muted">A quick overview of the pharmacy database.</p>
</section>

<?php if (isset($_GET['setup']) && $_GET['setup'] === 'required'): ?>
    <div class="notice notice-warning">Database setup is incomplete. Run the SQL files in the database folder.</div>
<?php endif; ?>

<section class="stats-grid">
    <?php foreach ($counts as $label => $count): ?>
        <article class="stat-card">
            <p class="muted"><?= e(ucfirst($label)) ?></p>
            <strong><?= $count ?></strong>
        </article>
    <?php endforeach; ?>
</section>

<section class="panel">
    <h2>Project status</h2>
    <p>PHP is connected to the <strong>pharmacy_db</strong> database.</p>
    <p class="muted">Use the navigation above to open each module. Placeholders lang to, palitan nyo nalang after..</p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
