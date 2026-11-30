<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function redirectWithCategoryFlash(string $type, string $message, string $query = ''): never
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    header('Location: ../pages/categories.php' . ($query !== '' ? '?' . $query : ''));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectWithCategoryFlash('warning', 'Invalid request method.');
}

$action = trim((string) ($_POST['action'] ?? ''));

if ($action === 'create' || $action === 'update') {
    $categoryName = trim((string) ($_POST['category_name'] ?? ''));

    if ($categoryName === '') {
        redirectWithCategoryFlash('warning', 'Category name is required.');
    }
    if (mb_strlen($categoryName) > 50) {
        redirectWithCategoryFlash('warning', 'Category name must not exceed 50 characters.');
    }

    if ($action === 'create') {
        try {
            $stmt = $pdo->prepare('INSERT INTO categories (category_name) VALUES (?)');
            $stmt->execute([$categoryName]);
            redirectWithCategoryFlash('success', '"' . $categoryName . '" was added successfully.');
        } catch (PDOException $exception) {
            if ($exception->getCode() === '23000') {
                redirectWithCategoryFlash('warning', 'A category with that name already exists.');
            }
            error_log('Category create error: ' . $exception->getMessage());
            redirectWithCategoryFlash('warning', 'Could not add category.');
        }
    }

    $categoryId = filter_var(
        trim((string) ($_POST['category_id'] ?? '')),
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );
    if ($categoryId === false) {
        redirectWithCategoryFlash('warning', 'Invalid category ID.');
    }

    $stmt = $pdo->prepare('SELECT category_name FROM categories WHERE category_id = ?');
    $stmt->execute([$categoryId]);
    if (!$stmt->fetch()) {
        redirectWithCategoryFlash('warning', 'Category does not exist.');
    }

    try {
        $stmt = $pdo->prepare('UPDATE categories SET category_name = ? WHERE category_id = ?');
        $stmt->execute([$categoryName, $categoryId]);
        redirectWithCategoryFlash('success', 'Category updated successfully.');
    } catch (PDOException $exception) {
        if ($exception->getCode() === '23000') {
            redirectWithCategoryFlash('warning', 'A category with that name already exists.', 'edit=' . $categoryId);
        }
        error_log('Category update error: ' . $exception->getMessage());
        redirectWithCategoryFlash('warning', 'Could not update category.', 'edit=' . $categoryId);
    }
}

if ($action === 'delete') {
    $categoryId = filter_var(
        trim((string) ($_POST['category_id'] ?? '')),
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );
    if ($categoryId === false) {
        redirectWithCategoryFlash('warning', 'Invalid category ID.');
    }

    $stmt = $pdo->prepare('SELECT category_name FROM categories WHERE category_id = ?');
    $stmt->execute([$categoryId]);
    $category = $stmt->fetch();
    if (!$category) {
        redirectWithCategoryFlash('warning', 'Category does not exist.');
    }

    try {
        $stmt = $pdo->prepare('DELETE FROM categories WHERE category_id = ?');
        $stmt->execute([$categoryId]);
        redirectWithCategoryFlash('success', '"' . $category['category_name'] . '" was deleted successfully.');
    } catch (PDOException $exception) {
        if ($exception->getCode() === '23000') {
            redirectWithCategoryFlash('warning', 'This category cannot be deleted while inventory items use it.');
        }
        error_log('Category delete error: ' . $exception->getMessage());
        redirectWithCategoryFlash('warning', 'Could not delete category.');
    }
}

redirectWithCategoryFlash('warning', 'Unknown category action.');
