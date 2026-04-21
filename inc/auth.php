<?php
declare(strict_types=1);

require_once __DIR__ . '/functions.php';

function login_user(array $user): void
{
    $_SESSION['user_id'] = $user['id'];
}

function logout_user(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 3600, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }

    setcookie('remember_email', '', time() - 3600, '/');
    session_destroy();
}

