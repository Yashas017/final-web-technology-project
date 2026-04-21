<?php
declare(strict_types=1);

require_once __DIR__ . '/inc/auth.php';

if (current_user()) {
    redirect('dashboard.php');
}

$pageTitle = 'Register';
$errors = [];

if (is_post_request()) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($name === '') {
        $errors[] = 'Name is required.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address.';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters.';
    }
    if ($password !== $confirmPassword) {
        $errors[] = 'Passwords do not match.';
    }

    $checkStmt = db()->prepare('SELECT id FROM users WHERE email = ?');
    $checkStmt->execute([$email]);
    if ($checkStmt->fetch()) {
        $errors[] = 'An account with this email already exists.';
    }

    if (!$errors) {
        $stmt = db()->prepare('INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)');
        $stmt->execute([$name, $email, $phone, password_hash($password, PASSWORD_DEFAULT)]);
        set_flash('success', 'Registration successful. Please log in.');
        redirect('login.php');
    }
}

require_once __DIR__ . '/inc/header.php';
?>
<section class="auth-section">
    <div class="auth-card">
        <p class="eyebrow">Create account</p>
        <h1>Register</h1>
        <?php if ($errors): ?>
            <div class="form-errors">
                <?php foreach ($errors as $error): ?>
                    <p><?= e($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <form method="post">
            <label>Name
                <input type="text" name="name" value="<?= e(old('name')) ?>" required>
            </label>
            <label>Email
                <input type="email" name="email" value="<?= e(old('email')) ?>" required>
            </label>
            <label>Phone
                <input type="text" name="phone" value="<?= e(old('phone')) ?>">
            </label>
            <label>Password
                <input type="password" name="password" required>
            </label>
            <label>Confirm Password
                <input type="password" name="confirm_password" required>
            </label>
            <button class="button full" type="submit">Create Account</button>
        </form>
    </div>
</section>
<?php require_once __DIR__ . '/inc/footer.php'; ?>

