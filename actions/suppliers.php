<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function redirectWithFlash(string $type, string $message, string $query = ''): never
{
    $_SESSION['flash'] = [
        'type'    => $type,
        'message' => $message,
    ];
    $location = '../pages/suppliers.php' . ($query !== '' ? '?' . $query : '');
    header('Location: ' . $location);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectWithFlash('warning', 'Invalid request method. Please use the form.');
}

$action = trim((string) ($_POST['action'] ?? ''));

// --- CREATE SUPPLIER ---
if ($action === 'create') {
    $supplierName  = trim((string) ($_POST['supplier_name'] ?? ''));
    $contactNumber = trim((string) ($_POST['contact_number'] ?? ''));

    if ($supplierName === '' || $contactNumber === '') {
        redirectWithFlash('warning', 'Warning: Supplier name and contact number are both required.');
    }

    if (mb_strlen($supplierName) > 100) {
        redirectWithFlash('warning', 'Warning: Supplier name must not exceed 100 characters.');
    }
    if (!preg_match('/^[0-9+\-\s()]{7,20}$/', $contactNumber)) {
        redirectWithFlash('warning', 'Warning: Contact number format is invalid (use 7–20 digits, +, -, or spaces).');
    }

    $dupStmt = $pdo->prepare(
        'SELECT COUNT(*) FROM suppliers WHERE LOWER(supplier_name) = LOWER(?) AND contact_number = ?'
    );
    $dupStmt->execute([$supplierName, $contactNumber]);
    if ((int) $dupStmt->fetchColumn() > 0) {
        redirectWithFlash('warning', 'Warning: Duplicate supplier record. A supplier with that name and contact number already exists.');
    }

    try {
        $stmt = $pdo->prepare('INSERT INTO suppliers (supplier_name, contact_number) VALUES (?, ?)');
        $stmt->execute([$supplierName, $contactNumber]);
        redirectWithFlash('success', 'Supplier "' . $supplierName . '" added successfully.');
    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {
            redirectWithFlash('warning', 'Warning: Duplicate supplier record already exists.');
        }
        error_log('Supplier create error: ' . $e->getMessage());
        redirectWithFlash('warning', 'Warning: Could not add supplier due to a database error.');
    }
}

// --- UPDATE SUPPLIER ---
if ($action === 'update') {
    $supplierId    = filter_input(INPUT_POST, 'supplier_id', FILTER_VALIDATE_INT);
    $supplierName  = trim((string) ($_POST['supplier_name'] ?? ''));
    $contactNumber = trim((string) ($_POST['contact_number'] ?? ''));

    if (!$supplierId || $supplierId <= 0) {
        redirectWithFlash('warning', 'Warning: Invalid supplier ID.');
    }

    $existsStmt = $pdo->prepare('SELECT COUNT(*) FROM suppliers WHERE supplier_id = ?');
    $existsStmt->execute([$supplierId]);
    if ((int) $existsStmt->fetchColumn() === 0) {
        redirectWithFlash('warning', 'Warning: Cannot update because that supplier record does not exist.');
    }

    if ($supplierName === '' || $contactNumber === '') {
        redirectWithFlash('warning', 'Warning: Supplier name and contact number are both required.', 'edit=' . $supplierId);
    }

    if (mb_strlen($supplierName) > 100) {
        redirectWithFlash('warning', 'Warning: Supplier name must not exceed 100 characters.', 'edit=' . $supplierId);
    }
    if (!preg_match('/^[0-9+\-\s()]{7,20}$/', $contactNumber)) {
        redirectWithFlash('warning', 'Warning: Contact number format is invalid (use 7–20 digits, +, -, or spaces).', 'edit=' . $supplierId);
    }

    $dupStmt = $pdo->prepare(
        'SELECT COUNT(*) FROM suppliers WHERE LOWER(supplier_name) = LOWER(?) AND contact_number = ? AND supplier_id <> ?'
    );
    $dupStmt->execute([$supplierName, $contactNumber, $supplierId]);
    if ((int) $dupStmt->fetchColumn() > 0) {
        redirectWithFlash('warning', 'Warning: Another supplier with the same name and contact number already exists.', 'edit=' . $supplierId);
    }

    try {
        $stmt = $pdo->prepare('UPDATE suppliers SET supplier_name = ?, contact_number = ? WHERE supplier_id = ?');
        $stmt->execute([$supplierName, $contactNumber, $supplierId]);
        redirectWithFlash('success', 'Supplier #' . $supplierId . ' updated successfully.');
    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {
            redirectWithFlash('warning', 'Warning: Duplicate supplier record already exists.', 'edit=' . $supplierId);
        }
        error_log('Supplier update error: ' . $e->getMessage());
        redirectWithFlash('warning', 'Warning: Could not update supplier due to a database error.', 'edit=' . $supplierId);
    }
}

// --- DELETE SUPPLIER ---
if ($action === 'delete') {
    $supplierId = filter_input(INPUT_POST, 'supplier_id', FILTER_VALIDATE_INT);

    if (!$supplierId || $supplierId <= 0) {
        redirectWithFlash('warning', 'Warning: Invalid supplier ID.');
    }

    $existsStmt = $pdo->prepare('SELECT supplier_name FROM suppliers WHERE supplier_id = ?');
    $existsStmt->execute([$supplierId]);
    $supplier = $existsStmt->fetch();

    if (!$supplier) {
        redirectWithFlash('warning', 'Warning: Cannot delete because supplier #' . $supplierId . ' does not exist.');
    }

    try {
        $stmt = $pdo->prepare('DELETE FROM suppliers WHERE supplier_id = ?');
        $stmt->execute([$supplierId]);
        redirectWithFlash('success', 'Supplier "' . $supplier['supplier_name'] . '" deleted successfully.');
    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {
            redirectWithFlash(
                'warning',
                'Warning: Cannot delete supplier "' . $supplier['supplier_name'] . '" because it is still referenced by existing inventory items.'
            );
        }
        error_log('Supplier delete error: ' . $e->getMessage());
        redirectWithFlash('warning', 'Warning: Could not delete supplier due to a database error.');
    }
}

redirectWithFlash('warning', 'Warning: Unknown action requested.');
