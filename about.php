<?php
declare(strict_types=1);

require_once __DIR__ . '/inc/functions.php';
$pageTitle = 'About';
require_once __DIR__ . '/inc/header.php';
?>
<section class="section">
    <div class="container prose">
        <p class="eyebrow">About the project</p>
        <h1>Why Student Marketplace exists</h1>
        <p>This project was designed as a Web Technologies capstone application. It focuses on a practical campus problem: students often need affordable books, calculators, and devices, while others have those same items lying unused.</p>
        <p>The application combines frontend design, JavaScript validation, server-side PHP logic, MySQL database integration, sessions, cookies, file upload, and CRUD operations in one complete system.</p>
        <div class="info-grid">
            <div class="info-card">
                <h3>Frontend</h3>
                <p>Responsive layout, reusable components, product cards, forms, and JavaScript enhancements.</p>
            </div>
            <div class="info-card">
                <h3>Backend</h3>
                <p>Authentication, product management, secure password hashing, validation, and protected routes.</p>
            </div>
            <div class="info-card">
                <h3>Database</h3>
                <p>MySQL stores users and product listings with relationships suitable for future extension.</p>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/inc/footer.php'; ?>

