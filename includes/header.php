<?php
$pageTitle = $pageTitle ?? 'Dashboard';
$currentPage = $currentPage ?? '';
$basePath = in_array($currentPage, ['medicines', 'categories', 'suppliers', 'sales'], true) ? '../' : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | Gamotika Admin Panel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e($basePath) ?>assets/css/style.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="<?= e($basePath) ?>index.php">
        <span class="brand-name">Gamotika</span>
        <span class="brand-panel">Admin Panel</span>
    </a>
    <nav aria-label="Main navigation">
        <a class="<?= $currentPage === 'dashboard' ? 'active' : '' ?>" href="<?= e($basePath) ?>index.php">Dashboard</a>
        <a class="<?= $currentPage === 'medicines' ? 'active' : '' ?>" href="<?= e($basePath) ?>pages/medicines.php">Medicines</a>
        <a class="<?= $currentPage === 'categories' ? 'active' : '' ?>" href="<?= e($basePath) ?>pages/categories.php">Categories</a>
        <a class="<?= $currentPage === 'suppliers' ? 'active' : '' ?>" href="<?= e($basePath) ?>pages/suppliers.php">Suppliers</a>
        <a class="<?= $currentPage === 'sales' ? 'active' : '' ?>" href="<?= e($basePath) ?>pages/sales.php">Sales</a>
    </nav>
</header>
<main class="container">
