<?php
$pageTitle = $pageTitle ?? 'Pharmacy Management System';
$currentPage = $currentPage ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | Pharmacy Management System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="index.php">Pharmacy Management System</a>
    <nav aria-label="Main navigation">
        <a class="<?= $currentPage === 'dashboard' ? 'active' : '' ?>" href="index.php">Dashboard</a>
        <a class="<?= $currentPage === 'medicines' ? 'active' : '' ?>" href="pages/medicines.php">Medicines</a>
        <a class="<?= $currentPage === 'categories' ? 'active' : '' ?>" href="pages/categories.php">Categories</a>
        <a class="<?= $currentPage === 'suppliers' ? 'active' : '' ?>" href="pages/suppliers.php">Suppliers</a>
        <a class="<?= $currentPage === 'sales' ? 'active' : '' ?>" href="pages/sales.php">Sales</a>
    </nav>
</header>
<main class="container">
