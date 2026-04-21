<?php
declare(strict_types=1);

require_once __DIR__ . '/inc/auth.php';

if (current_user()) {
    redirect('dashboard.php');
}

$pageTitle = 'Login';
$errors = [];
$rememberedEmail = $_COOKIE['remember_email'] ?? '';

if (is_post_request()) {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember_me']);

    $stmt = db()->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        $errors[] = 'Invalid email or password.';
    } else {
        login_user($user);

        if ($remember) {
            setcookie('remember_email', $email, time() + (86400 * 30), '/');
        } else {
            setcookie('remember_email', '', time() - 3600, '/');
        }

        set_flash('success', 'Welcome back, ' . $user['name'] . '.');
        redirect('dashboard.php');
    }
}

require_once __DIR__ . '/inc/header.php';
?>
<section class="auth-section">
    <div class="auth-card">
        <p class="eyebrow">Welcome back</p>
        <h1>Login</h1>
        <?php if ($errors): ?>
            <div class="form-errors">
                <?php foreach ($errors as $error): ?>
                    <p><?= e($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <form method="post">
            <label>Email
                <input type="email" name="email" value="<?= e(old('email', $rememberedEmail)) ?>" required>
            </label>
            <label>Password
                <input type="password" name="password" required>
            </label>
            <label class="checkbox-row">
                <input type="checkbox" name="remember_me" value="1">
                <span>Remember my email</span>
            </label>
            <button class="button full" type="submit">Login</button>
        </form>
    </div>
</section>
<?php require_once __DIR__ . '/inc/footer.php'; ?>
