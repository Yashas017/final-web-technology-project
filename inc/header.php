<?php
declare(strict_types=1);

require_once __DIR__ . '/functions.php';
$loggedInUser = current_user();
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? e($pageTitle) . ' | ' : '' ?><?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= e(app_url('assets/css/style.css')) ?>">
</head>
<body>
    <header class="site-header">
        <div class="container nav-shell">
            <a class="brand" href="<?= e(app_url('index.php')) ?>">
                <span class="brand-mark">SM</span>
                <span>
                    <strong><?= e(APP_NAME) ?></strong>
                    <small>Buy, sell, and reuse campus essentials</small>
                </span>
            </a>
            <nav class="main-nav">
                <a href="<?= e(app_url('index.php')) ?>">Home</a>
                <a href="<?= e(app_url('products.php')) ?>">Products</a>
                <a href="<?= e(app_url('about.php')) ?>">About</a>
                <a href="<?= e(app_url('contact.php')) ?>">Contact</a>
                <?php if ($loggedInUser): ?>
                    <a href="<?= e(app_url('dashboard.php')) ?>">Dashboard</a>
                    <a class="button small ghost" href="<?= e(app_url('logout.php')) ?>">Logout</a>
                <?php else: ?>
                    <a href="<?= e(app_url('login.php')) ?>">Login</a>
                    <a class="button small" href="<?= e(app_url('register.php')) ?>">Register</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <?php if ($flash): ?>
        <div class="container flash flash-<?= e($flash['type']) ?>">
            <?= e($flash['message']) ?>
        </div>
    <?php endif; ?>

    <main>

