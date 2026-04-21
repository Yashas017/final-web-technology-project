<?php
declare(strict_types=1);

require_once __DIR__ . '/inc/functions.php';
require_login();

$user = current_user();
$pageTitle = 'Dashboard';

$stmt = db()->prepare('SELECT * FROM products WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([$user['id']]);
$products = $stmt->fetchAll();

require_once __DIR__ . '/inc/header.php';
?>
<section class="section">
    <div class="container">
        <div class="dashboard-banner">
            <div>
                <p class="eyebrow">Student profile</p>
                <h1><?= e($user['name']) ?>'s Dashboard</h1>
                <p><?= e($user['email']) ?><?php if ($user['phone']): ?> | <?= e($user['phone']) ?><?php endif; ?></p>
            </div>
            <a class="button" href="<?= e(app_url('add-product.php')) ?>">Add Product</a>
        </div>

        <div class="product-grid">
            <?php if ($products): ?>
                <?php foreach ($products as $product): ?>
                    <article class="product-card">
                        <div class="product-card-image">
                            <?php if ($product['image']): ?>
                                <img src="<?= e(app_url('uploads/' . $product['image'])) ?>" alt="<?= e($product['title']) ?>">
                            <?php else: ?>
                                <div class="image-placeholder">No Image</div>
                            <?php endif; ?>
                        </div>
                        <div class="product-card-content">
                            <span class="badge"><?= e($product['category']) ?></span>
                            <h3><?= e($product['title']) ?></h3>
                            <div class="product-meta">
                                <strong><?= e(format_price($product['price'])) ?></strong>
                                <span><?= e(date('d M Y', strtotime($product['created_at']))) ?></span>
                            </div>
                            <div class="inline-actions">
                                <a class="text-link" href="<?= e(app_url('product-details.php?id=' . $product['id'])) ?>">View</a>
                                <a class="text-link" href="<?= e(app_url('edit-product.php?id=' . $product['id'])) ?>">Edit</a>
                                <a class="text-link danger-text" href="<?= e(app_url('delete-product.php?id=' . $product['id'])) ?>" onclick="return confirm('Delete this product?');">Delete</a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <p>You have not posted any products yet.</p>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/inc/footer.php'; ?>

