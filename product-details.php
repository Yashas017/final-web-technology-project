<?php
declare(strict_types=1);

require_once __DIR__ . '/inc/functions.php';

$id = (int) ($_GET['id'] ?? 0);
$stmt = db()->prepare(
    'SELECT p.*, u.name AS seller_name, u.email AS seller_email, u.phone AS seller_phone
     FROM products p
     JOIN users u ON u.id = p.user_id
     WHERE p.id = ?'
);
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    set_flash('error', 'Product not found.');
    redirect('products.php');
}

$pageTitle = $product['title'];
$viewer = current_user();
require_once __DIR__ . '/inc/header.php';
?>
<section class="section">
    <div class="container detail-grid">
        <div class="detail-image">
            <?php if ($product['image']): ?>
                <img src="<?= e(app_url('uploads/' . $product['image'])) ?>" alt="<?= e($product['title']) ?>">
            <?php else: ?>
                <div class="image-placeholder large">No Image Available</div>
            <?php endif; ?>
        </div>
        <div class="detail-content">
            <span class="badge"><?= e($product['category']) ?></span>
            <h1><?= e($product['title']) ?></h1>
            <p class="price-tag"><?= e(format_price($product['price'])) ?></p>
            <p><?= nl2br(e($product['description'])) ?></p>
            <div class="info-card">
                <h3>Seller Information</h3>
                <p><strong>Name:</strong> <?= e($product['seller_name']) ?></p>
                <p><strong>Email:</strong> <?= e($product['seller_email']) ?></p>
                <p><strong>Phone:</strong> <?= e($product['seller_phone'] ?: 'Not provided') ?></p>
            </div>
            <?php if ($viewer && (int) $viewer['id'] === (int) $product['user_id']): ?>
                <div class="inline-actions">
                    <a class="button" href="<?= e(app_url('edit-product.php?id=' . $product['id'])) ?>">Edit Listing</a>
                    <a class="button danger" href="<?= e(app_url('delete-product.php?id=' . $product['id'])) ?>" onclick="return confirm('Delete this product?');">Delete</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/inc/footer.php'; ?>
