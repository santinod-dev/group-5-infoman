<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function redirectWithSaleFlash(string $type, string $message, string $query = ''): never
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    header('Location: ../pages/sales.php' . ($query !== '' ? '?' . $query : ''));
    exit;
}

function validSaleId(mixed $value): int|false
{
    if (!is_string($value) && !is_int($value)) {
        return false;
    }

    return filter_var(
        trim((string) $value),
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );
}

function validSaleQuantity(mixed $value): int|false
{
    if (!is_string($value) && !is_int($value)) {
        return false;
    }

    return filter_var(
        trim((string) $value),
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectWithSaleFlash('warning', 'Invalid request method.');
}

$rawAction = $_POST['action'] ?? '';
$action = is_string($rawAction) ? trim($rawAction) : '';

if ($action === 'create') {
    $rawInventoryId = $_POST['inv_id'] ?? '';
    $inventoryId = is_string($rawInventoryId) ? trim($rawInventoryId) : '';
    $quantity = validSaleQuantity($_POST['quantity_sold'] ?? null);

    if (!preg_match('/^[0-9]{5}$/', $inventoryId)) {
        redirectWithSaleFlash('warning', 'Select a valid medicine.');
    }
    if ($quantity === false) {
        redirectWithSaleFlash('warning', 'Sale quantity must be a positive whole number.');
    }

    try {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare(
            'SELECT inv_prodname, inv_qty, inv_unprice
             FROM inventory
             WHERE inv_id = ?
             FOR UPDATE'
        );
        $stmt->execute([$inventoryId]);
        $item = $stmt->fetch();

        if (!$item) {
            $pdo->rollBack();
            redirectWithSaleFlash('warning', 'The selected medicine does not exist.');
        }
        if ($quantity > (int) $item['inv_qty']) {
            $available = (int) $item['inv_qty'];
            $pdo->rollBack();
            redirectWithSaleFlash('warning', 'Only ' . $available . ' unit(s) are available.');
        }

        $stmt = $pdo->prepare(
            'INSERT INTO sales (inv_id, quantity_sold, unit_price_at_sale)
             VALUES (?, ?, ?)'
        );
        $stmt->execute([$inventoryId, $quantity, $item['inv_unprice']]);

        $stmt = $pdo->prepare('UPDATE inventory SET inv_qty = inv_qty - ? WHERE inv_id = ?');
        $stmt->execute([$quantity, $inventoryId]);
        $pdo->commit();

        redirectWithSaleFlash('success', 'Sale recorded and inventory stock updated.');
    } catch (PDOException $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log('Sale create error: ' . $exception->getMessage());
        redirectWithSaleFlash('warning', 'Could not record the sale.');
    }
}

if ($action === 'update') {
    $saleId = validSaleId($_POST['sale_id'] ?? null);
    $quantity = validSaleQuantity($_POST['quantity_sold'] ?? null);

    if ($saleId === false) {
        redirectWithSaleFlash('warning', 'Invalid sale ID.');
    }
    if ($quantity === false) {
        redirectWithSaleFlash('warning', 'Sale quantity must be a positive whole number.', 'edit=' . $saleId);
    }

    try {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare(
            'SELECT inv_id, quantity_sold
             FROM sales
             WHERE sale_id = ?
             FOR UPDATE'
        );
        $stmt->execute([$saleId]);
        $sale = $stmt->fetch();

        if (!$sale) {
            $pdo->rollBack();
            redirectWithSaleFlash('warning', 'Sale does not exist.');
        }

        $stmt = $pdo->prepare('SELECT inv_qty FROM inventory WHERE inv_id = ? FOR UPDATE');
        $stmt->execute([$sale['inv_id']]);
        $item = $stmt->fetch();

        if (!$item) {
            $pdo->rollBack();
            redirectWithSaleFlash('warning', 'The inventory item for this sale no longer exists.');
        }

        $updatedStock = (int) $item['inv_qty'] + (int) $sale['quantity_sold'] - $quantity;
        if ($updatedStock < 0) {
            $available = (int) $item['inv_qty'] + (int) $sale['quantity_sold'];
            $pdo->rollBack();
            redirectWithSaleFlash(
                'warning',
                'Only ' . $available . ' unit(s) are available for this sale.',
                'edit=' . $saleId
            );
        }

        $stmt = $pdo->prepare('UPDATE inventory SET inv_qty = ? WHERE inv_id = ?');
        $stmt->execute([$updatedStock, $sale['inv_id']]);

        $stmt = $pdo->prepare('UPDATE sales SET quantity_sold = ? WHERE sale_id = ?');
        $stmt->execute([$quantity, $saleId]);
        $pdo->commit();

        redirectWithSaleFlash('success', 'Sale quantity updated and inventory stock adjusted.');
    } catch (PDOException $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log('Sale update error: ' . $exception->getMessage());
        redirectWithSaleFlash('warning', 'Could not update the sale.', 'edit=' . $saleId);
    }
}

if ($action === 'delete') {
    $saleId = validSaleId($_POST['sale_id'] ?? null);
    if ($saleId === false) {
        redirectWithSaleFlash('warning', 'Invalid sale ID.');
    }

    try {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare(
            'SELECT inv_id, quantity_sold
             FROM sales
             WHERE sale_id = ?
             FOR UPDATE'
        );
        $stmt->execute([$saleId]);
        $sale = $stmt->fetch();

        if (!$sale) {
            $pdo->rollBack();
            redirectWithSaleFlash('warning', 'Sale does not exist.');
        }

        $stmt = $pdo->prepare('UPDATE inventory SET inv_qty = inv_qty + ? WHERE inv_id = ?');
        $stmt->execute([(int) $sale['quantity_sold'], $sale['inv_id']]);

        $stmt = $pdo->prepare('DELETE FROM sales WHERE sale_id = ?');
        $stmt->execute([$saleId]);
        $pdo->commit();

        redirectWithSaleFlash('success', 'Sale deleted and inventory stock restored.');
    } catch (PDOException $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log('Sale delete error: ' . $exception->getMessage());
        redirectWithSaleFlash('warning', 'Could not delete the sale.');
    }
}

redirectWithSaleFlash('warning', 'Unknown sale action.');
