<?php
declare(strict_types=1);

require_once __DIR__ . '/inc/functions.php';
require_login();

$pageTitle = 'Add Product';
$errors = [];

if (is_post_request()) {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $category = trim($_POST['category'] ?? '');

    if ($title === '') {
        $errors[] = 'Title is required.';
    }
    if ($description === '') {
        $errors[] = 'Description is required.';
    }
    if (!is_numeric($price) || (float) $price <= 0) {
        $errors[] = 'Enter a valid price.';
    }
    if (!in_array($category, category_options(), true)) {
        $errors[] = 'Select a valid category.';
    }

    $imageName = null;

    if (!$errors) {
        try {
            $imageName = save_uploaded_image($_FILES['image'] ?? []);
            $stmt = db()->prepare('INSERT INTO products (user_id, title, description, price, category, image) VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->execute([$_SESSION['user_id'], $title, $description, $price, $category, $imageName]);
            set_flash('success', 'Product added successfully.');
            redirect('dashboard.php');
        } catch (Throwable $exception) {
            if ($imageName) {
                delete_uploaded_image($imageName);
            }
            $errors[] = $exception->getMessage();
        }
    }
}

require_once __DIR__ . '/inc/header.php';
?>
<section class="section">
    <div class="container narrow">
        <div class="section-heading">
            <div>
                <p class="eyebrow">New listing</p>
                <h1>Add Product</h1>
            </div>
        </div>

        <?php if ($errors): ?>
            <div class="form-errors">
                <?php foreach ($errors as $error): ?>
                    <p><?= e($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form class="form-card" method="post" enctype="multipart/form-data">
            <label>Product Title
                <input type="text" name="title" value="<?= e(old('title')) ?>" required>
            </label>
            <label>Description
                <textarea name="description" rows="5" required><?= e(old('description')) ?></textarea>
            </label>
            <div class="form-row">
                <label>Price
                    <input type="number" name="price" min="1" step="0.01" value="<?= e(old('price')) ?>" required>
                </label>
                <label>Category
                    <select name="category" required>
                        <option value="">Select category</option>
                        <?php foreach (category_options() as $option): ?>
                            <option value="<?= e($option) ?>" <?= old('category') === $option ? 'selected' : '' ?>><?= e($option) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
            </div>
            <label>Product Image
                <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
            </label>
            <button class="button" type="submit">Save Listing</button>
        </form>
    </div>
</section>
<?php require_once __DIR__ . '/inc/footer.php'; ?>

