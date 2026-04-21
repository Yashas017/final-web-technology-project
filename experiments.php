<?php
declare(strict_types=1);

require_once __DIR__ . '/inc/functions.php';

$pageTitle = 'Experiments 7 to 10';
require_once __DIR__ . '/inc/header.php';
?>
<section class="section">
    <div class="container">
        <div class="section-heading">
            <div>
                <p class="eyebrow">Web Technologies Lab</p>
                <h1>Experiments 7, 8, 9, and 10</h1>
                <p class="hero-copy">A clean submission-ready portfolio that moves from JavaScript interactivity to PHP form handling, MySQL CRUD, sessions, and cookies.</p>
            </div>
        </div>

        <div class="lab-grid">
            <article class="lab-card accent-card">
                <span class="badge">Experiment 7</span>
                <h2>JavaScript Market Manager</h2>
                <p>Client-side product handling with search, category filter, sorting, live statistics, and CSV export.</p>
                <a class="button" href="<?= e(app_url('experiment-7.php')) ?>">Open Exp 7</a>
            </article>

            <article class="lab-card">
                <span class="badge">Experiment 8</span>
                <h2>PHP Form Handling</h2>
                <p>Server-side validation is shown through registration, login, and contact form handling with safe input checks.</p>
                <a class="text-link" href="<?= e(app_url('register.php')) ?>">View registration flow</a>
            </article>

            <article class="lab-card">
                <span class="badge">Experiment 9</span>
                <h2>PHP + MySQL CRUD</h2>
                <p>Products are created, stored, updated, retrieved, and deleted from MySQL with image upload support.</p>
                <a class="text-link" href="<?= e(app_url('products.php')) ?>">Browse database-backed listings</a>
            </article>

            <article class="lab-card">
                <span class="badge">Experiment 10</span>
                <h2>Sessions and Cookies</h2>
                <p>User authentication uses sessions, while the login form demonstrates a remember-me cookie for persistent details.</p>
                <a class="text-link" href="<?= e(app_url('login.php')) ?>">Open login flow</a>
            </article>
        </div>
    </div>
</section>

<section class="section alt">
    <div class="container">
        <div class="section-heading">
            <div>
                <p class="eyebrow">Submission Notes</p>
                <h2>How this project maps to the lab</h2>
            </div>
        </div>

        <div class="timeline-grid">
            <div class="timeline-card">
                <strong>7</strong>
                <div>
                    <h3>Event Handling and DOM Updates</h3>
                    <p>Search input, filter dropdown, sorting controls, live value calculations, and downloadable CSV are all handled in JavaScript.</p>
                </div>
            </div>
            <div class="timeline-card">
                <strong>8</strong>
                <div>
                    <h3>PHP Validation</h3>
                    <p>Forms validate data on the server, show helpful errors, and preserve values during submission when possible.</p>
                </div>
            </div>
            <div class="timeline-card">
                <strong>9</strong>
                <div>
                    <h3>Database Operations</h3>
                    <p>The marketplace stores users and product listings in MySQL and supports CRUD flows through protected pages.</p>
                </div>
            </div>
            <div class="timeline-card">
                <strong>10</strong>
                <div>
                    <h3>State Across Pages</h3>
                    <p>Sessions keep users logged in across pages, and cookies remember login email for a smoother return experience.</p>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/inc/footer.php'; ?>
