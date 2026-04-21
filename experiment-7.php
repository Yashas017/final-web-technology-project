<?php
declare(strict_types=1);

require_once __DIR__ . '/inc/functions.php';

$pageTitle = 'Experiment 7';
$marketItems = [
    ['name' => 'Engineering Drawing Kit', 'category' => 'Stationery', 'price' => 299, 'stock' => 18, 'rating' => 4.4],
    ['name' => 'Data Structures Textbook', 'category' => 'Books', 'price' => 420, 'stock' => 11, 'rating' => 4.8],
    ['name' => 'Lab Record Bundle', 'category' => 'Lab Equipment', 'price' => 180, 'stock' => 26, 'rating' => 4.1],
    ['name' => 'Bluetooth Keyboard', 'category' => 'Electronics', 'price' => 899, 'stock' => 7, 'rating' => 4.6],
    ['name' => 'Casio FX-991ES Plus', 'category' => 'Calculator', 'price' => 760, 'stock' => 9, 'rating' => 4.9],
    ['name' => 'Hostel Study Chair', 'category' => 'Furniture', 'price' => 1250, 'stock' => 4, 'rating' => 4.0],
    ['name' => 'Python Notes Set', 'category' => 'Books', 'price' => 150, 'stock' => 32, 'rating' => 4.3],
    ['name' => 'USB Study Lamp', 'category' => 'Electronics', 'price' => 340, 'stock' => 15, 'rating' => 4.5],
];

require_once __DIR__ . '/inc/header.php';
?>
<section class="section exp7-hero">
    <div class="container hero-grid">
        <div>
            <p class="eyebrow">Experiment 7</p>
            <h1>JavaScript Market Products Management</h1>
            <p class="hero-copy">This experiment demonstrates event handling with instant search, sorting, category filtering, live market-value calculations, and CSV export using only frontend JavaScript.</p>
            <div class="hero-actions">
                <a class="button" href="#marketManager">Try the controls</a>
                <a class="button ghost" href="<?= e(app_url('experiments.php')) ?>">Back to all experiments</a>
            </div>
        </div>
        <div class="hero-card">
            <h2>Included interactions</h2>
            <ul>
                <li>Search by product name</li>
                <li>Sort by price, stock, or rating</li>
                <li>Filter products by category</li>
                <li>Download filtered data as CSV</li>
            </ul>
        </div>
    </div>
</section>

<section class="section" id="marketManager">
    <div class="container">
        <div class="section-heading">
            <div>
                <p class="eyebrow">Interactive Demo</p>
                <h2>Manage sample market products</h2>
            </div>
        </div>

        <div class="market-shell" data-market-manager='<?= e(json_encode($marketItems, JSON_THROW_ON_ERROR)) ?>'>
            <div class="market-controls">
                <label>Search
                    <input type="search" id="marketSearch" placeholder="Search products like calculator or notes">
                </label>
                <label>Category
                    <select id="marketCategory">
                        <option value="All">All categories</option>
                        <?php foreach (category_options() as $option): ?>
                            <option value="<?= e($option) ?>"><?= e($option) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>Sort by
                    <select id="marketSort">
                        <option value="default">Default order</option>
                        <option value="price-low">Price: Low to High</option>
                        <option value="price-high">Price: High to Low</option>
                        <option value="stock-high">Stock: High to Low</option>
                        <option value="rating-high">Rating: High to Low</option>
                    </select>
                </label>
                <button class="button ghost" type="button" id="marketReset">Reset</button>
                <button class="button" type="button" id="marketCsv">Download CSV</button>
            </div>

            <div class="stats-grid" id="marketStats">
                <article class="stat-card">
                    <span>Total products</span>
                    <strong data-stat="count">0</strong>
                </article>
                <article class="stat-card">
                    <span>Total stock</span>
                    <strong data-stat="stock">0</strong>
                </article>
                <article class="stat-card">
                    <span>Market value</span>
                    <strong data-stat="value">Rs. 0</strong>
                </article>
                <article class="stat-card">
                    <span>Top category</span>
                    <strong data-stat="category">-</strong>
                </article>
            </div>

            <div class="market-results-bar">
                <p id="marketSummary">Showing all products.</p>
            </div>

            <div class="market-grid" id="marketGrid"></div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/inc/footer.php'; ?>
