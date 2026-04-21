<?php
declare(strict_types=1);

require_once __DIR__ . '/inc/auth.php';

logout_user();
session_start();
set_flash('success', 'You have been logged out.');
redirect('login.php');

