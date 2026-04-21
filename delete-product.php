<?php
declare(strict_types=1);

require_once __DIR__ . '/inc/functions.php';
require_login();

$id = (int) ($_GET['id'] ?? 0);
$stmt = db()->prepare('SELECT image FROM products WHERE id = ? AND user_id = ?');
$stmt->execute([$id, $_SESSION['user_id']]);
$product = $stmt->fetch();

if (!$product) {
    set_flash('error', 'Product not found or access denied.');
    redirect('dashboard.php');
}

delete_uploaded_image($product['image']);

$deleteStmt = db()->prepare('DELETE FROM products WHERE id = ? AND user_id = ?');
$deleteStmt->execute([$id, $_SESSION['user_id']]);

set_flash('success', 'Product deleted successfully.');
redirect('dashboard.php');
