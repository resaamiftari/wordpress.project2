<?php
$page_title = 'About Us';
$page_heading = 'About Us';
$current_page = 'about';
include __DIR__ . '/header.php';
?>

    <main class="container about-page">
        <section class="about-card">
            <h2 class="section-title">Our Story</h2>
            <p>We started as a small neighborhood roasting table and grew into a coffee house focused on craft, consistency, and calm atmosphere. Every coffee is selected for quality and roasted to highlight its natural character.</p>
            <p>Our team believes coffee should be both approachable and expressive. Whether you enjoy bold espresso or smooth cold brew, we design each cup to be memorable and easy to love.</p>
        </section>

        <section class="about-grid">
            <article class="about-item">
                <h3>Bean Selection</h3>
                <p>Seasonal lots from trusted farms, cupped weekly for freshness and profile clarity.</p>
            </article>
            <article class="about-item">
                <h3>Roasting Style</h3>
                <p>Small-batch roasting tuned to preserve sweetness, aroma, and balanced body.</p>
            </article>
            <article class="about-item">
                <h3>Customer Experience</h3>
                <p>Simple ordering, honest pricing, and warm service from first sip to final pour.</p>
            </article>
        </section>
    </main>

    <?php include __DIR__ . '/footer.php'; ?>
    <script src="<?php echo htmlspecialchars($theme_url); ?>/script.js"></script>
</body>
</html>
