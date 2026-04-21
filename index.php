<?php
declare(strict_types=1);

require_once __DIR__ . '/inc/functions.php';

$pageTitle = 'Home';

$featuredStmt = db()->query(
    'SELECT p.*, u.name AS seller_name
     FROM products p
     JOIN users u ON u.id = p.user_id
     ORDER BY p.created_at DESC
     LIMIT 6'
);
$featuredProducts = $featuredStmt->fetchAll();
$categories = fetch_categories_with_counts();

require_once __DIR__ . '/inc/header.php';
?>
<section class="hero">
    <div class="container">
        <div>
            <p class="eyebrow">Campus buying made simple</p>
            <h1>Sell unused items. Find student-friendly deals.</h1>
            <p class="hero-copy">Student Marketplace helps learners buy and sell textbooks, calculators, electronics, and other essentials with a clean, fast, and familiar interface.</p>
            <div class="hero-actions">
                <a class="button" href="<?= e(app_url('products.php')) ?>">Explore Listings</a>
                <a class="button ghost" href="<?= e(app_url('add-product.php')) ?>">Sell an Item</a>
            </div>
        </div>
        
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-heading">
            <div>
                <p class="eyebrow">Categories</p>
                <h2>Popular item groups</h2>
            </div>
        </div>
        <div class="category-grid">
            <?php if ($categories): ?>
                <?php foreach ($categories as $category): ?>
                    <a class="category-card" href="<?= e(app_url('products.php?category=' . urlencode($category['category']))) ?>">
                        <strong><?= e($category['category']) ?></strong>
                        <span><?= (int) $category['total'] ?> listing(s)</span>
                    </a>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No categories to show yet. Add the first product to get started.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="section alt">
    <div class="container">
        <div class="section-heading">
            <div>
                <p class="eyebrow">Latest listings</p>
                <h2>Fresh from student sellers</h2>
            </div>
            <a class="text-link" href="<?= e(app_url('products.php')) ?>">View all products</a>
        </div>
        <div class="product-grid">
            <?php if ($featuredProducts): ?>
                <?php foreach ($featuredProducts as $product): ?>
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
                            <p><?= e(substr($product['description'], 0, 90)) ?>...</p>
                            <div class="product-meta">
                                <strong><?= e(format_price($product['price'])) ?></strong>
                                <span>Seller: <?= e($product['seller_name']) ?></span>
                            </div>
                            <a class="text-link" href="<?= e(app_url('product-details.php?id=' . $product['id'])) ?>">See details</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No products yet. Be the first student to post a listing.</p>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/inc/footer.php'; ?>
