<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

function app_url(string $path = ''): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}

function is_post_request(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): void
{
    header('Location: ' . app_url($path));
    exit;
}

function current_user(): ?array
{
    if (!isset($_SESSION['user_id'])) {
        return null;
    }

    $stmt = db()->prepare('SELECT id, name, email, phone, created_at FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();

    return $user ?: null;
}

function require_login(): void
{
    if (!isset($_SESSION['user_id'])) {
        set_flash('error', 'Please log in to continue.');
        redirect('login.php');
    }
}

function old(string $key, string $default = ''): string
{
    return $_POST[$key] ?? $default;
}

function format_price($price): string
{
    return 'Rs. ' . number_format((float) $price, 2);
}

function category_options(): array
{
    return ['Books', 'Electronics', 'Stationery', 'Lab Equipment', 'Calculator', 'Furniture', 'Other'];
}

function save_uploaded_image(array $file): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Image upload failed.');
    }

    if (($file['size'] ?? 0) > MAX_UPLOAD_SIZE) {
        throw new RuntimeException('Image must be smaller than 2 MB.');
    }

    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $mime = mime_content_type($file['tmp_name']);
    if (!isset($allowed[$mime])) {
        throw new RuntimeException('Only JPG, PNG, or WEBP images are allowed.');
    }

    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0777, true);
    }

    $filename = uniqid('product_', true) . '.' . $allowed[$mime];
    $target = UPLOAD_DIR . $filename;
    if (!move_uploaded_file($file['tmp_name'], $target)) {
        throw new RuntimeException('Unable to save uploaded image.');
    }

    return $filename;
}

function delete_uploaded_image(?string $filename): void
{
    if (!$filename) {
        return;
    }

    $path = UPLOAD_DIR . $filename;
    if (is_file($path)) {
        unlink($path);
    }
}

function fetch_categories_with_counts(): array
{
    $stmt = db()->query('SELECT category, COUNT(*) AS total FROM products GROUP BY category ORDER BY total DESC, category ASC');
    return $stmt->fetchAll();
}

