<?php require_once __DIR__ . '/../config/database.php'; $pageTitle = $pageTitle ?? 'Rahul Canteen'; ?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($pageTitle) ?> · Rahul Canteen</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= h(($assetPrefix ?? '') . 'css/style.css') ?>">
</head>
<body>
<header class="site-header"><div class="container nav-wrap">
    <a class="brand" href="<?= h(($assetPrefix ?? '') . 'index.php') ?>"><img src="<?= h(($assetPrefix ?? '') . 'assets/images/rahul-canteen-logo.png') ?>" alt="Rahul Canteen logo"><span><strong>RAHUL CANTEEN</strong><small>SMKN 1 CIBINONG</small></span></a>
    <nav><a href="<?= h(($assetPrefix ?? '') . 'menu.php') ?>">Menu</a><a href="<?= h(($assetPrefix ?? '') . 'order.php') ?>">Cek Pesanan</a><a class="admin-link" href="<?= h(($assetPrefix ?? '') . 'admin/login.php') ?>">Admin Login</a></nav>
    <div class="nav-actions"><a class="account-pill" href="<?= h(($assetPrefix ?? '') . 'index.php#akun') ?>">👤 <span><?= !empty($_SESSION['customer_name']) ? h($_SESSION['customer_name']) : 'Masuk' ?></span></a><?php if (!empty($_SESSION['customer_id'])): ?><form class="logout-form" method="post" action="<?= h(($assetPrefix ?? '') . 'account_logout.php') ?>"><input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>"><input type="hidden" name="cart_json" data-logout-cart value="[]"><button class="logout-button" type="submit">Keluar</button></form><?php endif; ?><a class="cart-pill" href="<?= h(($assetPrefix ?? '') . 'cart.php') ?>">🛒 <span>Keranjang</span><b data-cart-count>0</b></a></div>
</div></header>
<main>
