<?php
declare(strict_types=1);

require_once __DIR__ . '/inc/functions.php';

$pageTitle = 'Products';

$search = trim($_GET['search'] ?? '');
$category = trim($_GET['category'] ?? '');

$sql = 'SELECT p.*, u.name AS seller_name
        FROM products p
        JOIN users u ON u.id = p.user_id
        WHERE 1 = 1';
$params = [];

if ($search !== '') {
    $sql .= ' AND (p.title LIKE :search OR p.description LIKE :search)';
    $params['search'] = '%' . $search . '%';
}

if ($category !== '') {
    $sql .= ' AND p.category = :category';
    $params['category'] = $category;
}

$sql .= ' ORDER BY p.created_at DESC';

$stmt = db()->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();
$categories = category_options();

require_once __DIR__ . '/inc/header.php';
?>
<section class="section">
    <div class="container">
        <div class="section-heading">
            <div>
                <p class="eyebrow">Browse Listings</p>
                <h1>Student Products</h1>
            </div>
        </div>

        <form class="filter-form" method="get">
            <input type="text" name="search" placeholder="Search by title or description" value="<?= e($search) ?>">
            <select name="category">
                <option value="">All categories</option>
                <?php foreach ($categories as $option): ?>
                    <option value="<?= e($option) ?>" <?= $category === $option ? 'selected' : '' ?>><?= e($option) ?></option>
                <?php endforeach; ?>
            </select>
            <button class="button" type="submit">Filter</button>
        </form>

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
                            <p><?= e(substr($product['description'], 0, 100)) ?>...</p>
                            <div class="product-meta">
                                <strong><?= e(format_price($product['price'])) ?></strong>
                                <span><?= e($product['seller_name']) ?></span>
                            </div>
                            <a class="text-link" href="<?= e(app_url('product-details.php?id=' . $product['id'])) ?>">See details</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No matching products found.</p>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/inc/footer.php'; ?>

