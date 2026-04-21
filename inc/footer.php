    </main>

    <footer class="site-footer">
        <div class="container footer-grid">
            <div>
                <h3><?= e(APP_NAME) ?></h3>
                <p>A capstone-ready PHP and MySQL web application for students to list and discover useful campus items.</p>
            </div>
            <div>
                <h4>Quick Links</h4>
                <a href="<?= e(app_url('products.php')) ?>">Browse Products</a>
                <a href="<?= e(app_url('dashboard.php')) ?>">Dashboard</a>
                <a href="<?= e(app_url('contact.php')) ?>">Contact</a>
            </div>
            <div>
                <h4>Tech Used</h4>
                <p>HTML, CSS, JavaScript, PHP, MySQL, sessions, cookies, and file upload.</p>
            </div>
        </div>
    </footer>

    <script src="<?= e(app_url('assets/js/main.js')) ?>"></script>
</body>
</html>
