<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= e($pageTitle) ?> | Shopping Cart App</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <h1>Shopping Cart App</h1>
    <nav>
        <a href="index.php?page=catalog">Catalog</a>
        <a href="index.php?page=cart">Cart</a>
    </nav>
</header>
<main>
<?php if (!empty($flash)): ?>
    <div class="flash <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
<?php endif; ?>