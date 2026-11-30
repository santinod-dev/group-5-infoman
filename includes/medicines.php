<?php
declare(strict_types=1);

require_once __DIR__ . './includes/bootstrap.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function redirectWithFlash(string $type, string $message, string $query = ''): never
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    $location = '../pages/medicines.php' . ($query !== '' ? '?' . $query : '');
    header('Location: ' . $location);
    exit;
}

function validateInventory(PDO $pdo, array $d, bool $isCreate): ?string
{
    if ($isCreate && !preg_match('/^[0-9]{5}$/', $d['inv_id'])) {
        return 'WARNING: ID must be 5 digits.';
    }
    if ($d['inv_prodname'] === '') {
        return 'WARNING: Product name is needed.';
    }
    if (mb_strlen($d['inv_prodname']) > 100) {
        return 'Warning: Medicine name must not exceed 100 characters.';
    }

    if (!preg_match('/^[A-Z]{2}-[0-9]{4}$/', $d['inv_tag'])) {
        return 'WARNING: Tag does not follow the format.';
    }
    $dt = DateTime::createFromFormat('Y-m-d', $d['inv_exp']);
    if (!$dt || $dt->format('Y-m-d') !== $d['inv_exp']) {
        return 'WARNING: Expiry does not use a valid date format, use YYYY-MM-DD.';
    }
    if ($d['inv_exp'] < '2026-12-01' || $d['inv_exp'] > '2031-12-31') {
        return 'WARNING: Expiration date should be between ' . '2026-12-01' . ' and ' . '2031-12-31' . '.';
    }
    if (!preg_match('/^[0-9]{1,8}(\.[0-9]{1,2})?$/', $d['inv_unprice'])) {
        return 'WARNING: Invalid Unit Price.';
    }
    if (filter_var($d['inv_qty'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]) === false) {
        return 'WARNING: Stock quantity must be a whole number.';
    }
	
	//Supplier and Category checker
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM categories WHERE category_id = ?');
    $stmt->execute([$d['category_id']]);
    if ((int) $stmt->fetchColumn() === 0) {
        return 'WARNING: Invalid category.';
    }
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM suppliers WHERE supplier_id = ?');
    $stmt->execute([$d['supplier_id']]);
    if ((int) $stmt->fetchColumn() === 0) {
        return 'WARNING: Invalid supplier.';
    }
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM inventory WHERE inv_tag = ? AND inv_id <> ?');
    $stmt->execute([$d['inv_tag'], $d['inv_id']]);
    if ((int) $stmt->fetchColumn() > 0) {
        return 'WARNING: This tag is already used by another medicine.';
    }
    return null;
}


function readMedicineForm(): array
{
    return [
        'inv_id'       => trim((string) ($_POST['inv_id'] ?? '')),
        'inv_prodname' => trim((string) ($_POST['inv_prodname'] ?? '')),
        'inv_tag'      => strtoupper(trim((string) ($_POST['inv_tag'] ?? ''))),
        'inv_exp'      => trim((string) ($_POST['inv_exp'] ?? '')),
        'inv_unprice'  => trim((string) ($_POST['inv_unprice'] ?? '')),
        'inv_qty'      => trim((string) ($_POST['inv_qty'] ?? '')),
        'category_id'  => trim((string) ($_POST['category_id'] ?? '')),
        'supplier_id'  => trim((string) ($_POST['supplier_id'] ?? '')),
    ];
}

if($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectWithFlash('warning', 'Invalid request method.');
}

$action = trim((string) ($_POST['action'] ?? ''));

if($action === 'create') {
    $d = readMedicineForm();
    $error = validateInventory($pdo, $d, true);
    if ($error !== null) {
        redirectWithFlash('warning', $error);
    }
	//check id thing
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM inventory WHERE inv_id = ?');
    $stmt->execute([$d['inv_id']]);
    if ((int) $stmt->fetchColumn() > 0) {
        redirectWithFlash('warning', 'WARNING: ID ' . $d['inv_id'] . ' is already used by another record.');
    }
    try {
        $stmt = $pdo->prepare(
            'INSERT INTO inventory (inv_id, inv_prodname, inv_tag, inv_exp, inv_unprice, inv_qty, category_id, supplier_id)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $d['inv_id'], $d['inv_prodname'], $d['inv_tag'], $d['inv_exp'],
            $d['inv_unprice'], (int) $d['inv_qty'], (int) $d['category_id'], (int) $d['supplier_id'],
        ]);
        redirectWithFlash('success', '"' . $d['inv_prodname'] . '" is added successfully.');
    } catch (PDOException $e) {
        error_log('Medicine create error: ' . $e->getMessage());
        redirectWithFlash('warning', 'WARNING: Could not add medicine.');
    }
}

if ($action === 'update') {
    $d = readMedicineForm();

    if (!preg_match('/^[0-9]{5}$/', $d['inv_id'])) {
        redirectWithFlash('warning', 'Warning: Invalid ID.');
    }

    $stmt = $pdo->prepare('SELECT COUNT(*) FROM inventory WHERE inv_id = ?');
    $stmt->execute([$d['inv_id']]);
    if ((int) $stmt->fetchColumn() === 0) {
        redirectWithFlash('warning', 'Warning: Cannot be updated. Medicine does not exist.');
    }

    $error = validateInventory($pdo, $d, false);
    if ($error !== null) {
        redirectWithFlash('warning', $error, 'edit=' . $d['inv_id']);
    }

    try {
        $stmt = $pdo->prepare(
            'UPDATE inventory
             SET inv_prodname = ?, inv_tag = ?, inv_exp = ?, inv_unprice = ?, inv_qty = ?, category_id = ?, supplier_id = ?
             WHERE inv_id = ?'
        );
        $stmt->execute([
            $d['inv_prodname'], $d['inv_tag'], $d['inv_exp'], $d['inv_unprice'],
            (int) $d['inv_qty'], (int) $d['category_id'], (int) $d['supplier_id'], $d['inv_id'],
        ]);
        redirectWithFlash('success', '#' . $d['inv_id'] . ' updated successfully.');
    } catch (PDOException $e) {
        error_log('Medicine update error: ' . $e->getMessage());
        redirectWithFlash('warning', 'WARNING: Could not update medicine.', 'edit=' . $d['inv_id']);
    }
}

if ($action === 'delete') {
    $invId = trim((string) ($_POST['inv_id'] ?? ''));

    if (!preg_match('/^[0-9]{5}$/', $invId)) {
        redirectWithFlash('warning', 'WARNING: Invalid medicine ID.');
    }

    $stmt = $pdo->prepare('SELECT inv_prodname FROM inventory WHERE inv_id = ?');
    $stmt->execute([$invId]);
    $med = $stmt->fetch();

    if (!$med) {
        redirectWithFlash('warning', 'WARNING: #' . $invId . ' does not exist. It cannot be deleted');
    }

    try {
        $stmt = $pdo->prepare('DELETE FROM inventory WHERE inv_id = ?');
        $stmt->execute([$invId]);
        redirectWithFlash('success', '"' . $med['inv_prodname'] . '" has been deleted successfully.');
    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {
            redirectWithFlash('warning', 'WARNING: "' . $med['inv_prodname'] . '" has existing sales records.');
        }
        error_log('Medicine delete error: ' . $e->getMessage());
        redirectWithFlash('warning', 'WARNING: Could not delete medicine.');
    }
}

if ($action === 'stock') {
    $invId  = trim((string) ($_POST['inv_id'] ?? ''));
    $change = filter_var(trim((string) ($_POST['change'] ?? '')), FILTER_VALIDATE_INT);
    if (!preg_match('/^[0-9]{5}$/', $invId)) {
        redirectWithFlash('warning', 'WARNING Invalid medicine ID.');
    }
    if ($change === false || $change === 0) {
        redirectWithFlash('warning', 'WARNING: Stock change must be a whole number..');
    }
    $stmt = $pdo->prepare('SELECT inv_prodname, inv_qty FROM inventory WHERE inv_id = ?');
    $stmt->execute([$invId]);
    $med = $stmt->fetch();
    if (!$med) {
        redirectWithFlash('warning', 'WARNING: Medicine does not exist.');
    }
    $newQty = (int) $med['inv_qty'] + $change;
    if ($newQty < 0) {
        redirectWithFlash('warning', 'WARNING: "' . $med['inv_prodname'] . '" only has ' . $med['inv_qty'] . ' unit(s).');
    }
    try {
        $stmt = $pdo->prepare('UPDATE inventory SET inv_qty = ? WHERE inv_id = ?');
        $stmt->execute([$newQty, $invId]);
        redirectWithFlash('success', 'Stock for "' . $med['inv_prodname'] . '" is now ' . $newQty . '.');
    } catch (PDOException $e) {
        error_log('Medicine stock error: ' . $e->getMessage());
        redirectWithFlash('warning', 'WARNING: Stock cannot be updated.');
    }
}

redirectWithFlash('warning', 'WARNING: Unknown request.');
