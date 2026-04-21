<?php
declare(strict_types=1);

require_once __DIR__ . '/inc/functions.php';
require_login();

$id = (int) ($_GET['id'] ?? 0);
$stmt = db()->prepare('SELECT * FROM products WHERE id = ? AND user_id = ?');
$stmt->execute([$id, $_SESSION['user_id']]);
$product = $stmt->fetch();

if (!$product) {
    set_flash('error', 'Product not found or access denied.');
    redirect('dashboard.php');
}

$pageTitle = 'Edit Product';
$errors = [];

if (is_post_request()) {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $removeImage = isset($_POST['remove_image']);
    $imageName = $product['image'];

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

    if (!$errors) {
        try {
            if ($removeImage) {
                delete_uploaded_image($product['image']);
                $imageName = null;
            }

            if (!empty($_FILES['image']['name'])) {
                $newImage = save_uploaded_image($_FILES['image']);
                if ($product['image'] && $product['image'] !== $newImage) {
                    delete_uploaded_image($product['image']);
                }
                $imageName = $newImage;
            }

            $updateStmt = db()->prepare('UPDATE products SET title = ?, description = ?, price = ?, category = ?, image = ? WHERE id = ? AND user_id = ?');
            $updateStmt->execute([$title, $description, $price, $category, $imageName, $id, $_SESSION['user_id']]);
            set_flash('success', 'Product updated successfully.');
            redirect('dashboard.php');
        } catch (Throwable $exception) {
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
                <p class="eyebrow">Update listing</p>
                <h1>Edit Product</h1>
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
                <input type="text" name="title" value="<?= e(old('title', $product['title'])) ?>" required>
            </label>
            <label>Description
                <textarea name="description" rows="5" required><?= e(old('description', $product['description'])) ?></textarea>
            </label>
            <div class="form-row">
                <label>Price
                    <input type="number" name="price" min="1" step="0.01" value="<?= e(old('price', (string) $product['price'])) ?>" required>
                </label>
                <label>Category
                    <select name="category" required>
                        <?php foreach (category_options() as $option): ?>
                            <option value="<?= e($option) ?>" <?= old('category', $product['category']) === $option ? 'selected' : '' ?>><?= e($option) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
            </div>
            <?php if ($product['image']): ?>
                <div class="current-image">
                    <img src="<?= e(app_url('uploads/' . $product['image'])) ?>" alt="<?= e($product['title']) ?>">
                    <label class="checkbox-row">
                        <input type="checkbox" name="remove_image" value="1">
                        <span>Remove current image</span>
                    </label>
                </div>
            <?php endif; ?>
            <label>Replace Image
                <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
            </label>
            <button class="button" type="submit">Update Listing</button>
        </form>
    </div>
</section>
<?php require_once __DIR__ . '/inc/footer.php'; ?>

