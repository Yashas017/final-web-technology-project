<?php
declare(strict_types=1);

require_once __DIR__ . '/inc/functions.php';
$pageTitle = 'Contact';
$messageSent = false;
$errors = [];

if (is_post_request()) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || $email === '' || $message === '') {
        $errors[] = 'Please fill in all contact form fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    } else {
        $messageSent = true;
    }
}

require_once __DIR__ . '/inc/header.php';
?>
<section class="section">
    <div class="container narrow">
        <div class="section-heading">
            <div>
                <p class="eyebrow">Contact</p>
                <h1>Get in touch</h1>
            </div>
        </div>
        <?php if ($messageSent): ?>
            <div class="flash flash-success">Message submitted successfully. In a production version this would be stored or emailed.</div>
        <?php endif; ?>
        <?php if ($errors): ?>
            <div class="form-errors">
                <?php foreach ($errors as $error): ?>
                    <p><?= e($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <form class="form-card" method="post" id="contactForm">
            <label>Name
                <input type="text" name="name" required>
            </label>
            <label>Email
                <input type="email" name="email" required>
            </label>
            <label>Message
                <textarea name="message" rows="5" required></textarea>
            </label>
            <button class="button" type="submit">Send Message</button>
        </form>
    </div>
</section>
<?php require_once __DIR__ . '/inc/footer.php'; ?>

