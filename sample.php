<?php
$page_title = 'Sample';
$page_heading = 'Sample Page';
$current_page = 'sample';
include __DIR__ . '/header.php';
?>

    <main class="container about-page">
        <section class="about-card">
            <h2 class="section-title">Sample Content Block</h2>
            <p>This is a sample page you can edit later with your own text, images, or promotional content.</p>
            <p>Use this page for announcements, featured menus, or campaign landing content.</p>
            <a class="btn hero-btn" href="<?php echo htmlspecialchars($shop_url); ?>">Go to Shop</a>
        </section>
    </main>

    <?php include __DIR__ . '/footer.php'; ?>
    <script src="<?php echo htmlspecialchars($theme_url); ?>/script.js"></script>
</body>
</html>
