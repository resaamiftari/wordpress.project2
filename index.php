<?php
$page_title = 'Home';
$page_heading = 'Home';
$current_page = 'home';

$featured = [
    [
        'name' => 'Single Origin Pour Over',
        'description' => 'Bright notes, floral aroma, and a delicate finish.',
        'image' => 'https://via.placeholder.com/200?text=Pour+Over'
    ],
    [
        'name' => 'Signature Cappuccino',
        'description' => 'Creamy and balanced with velvety microfoam.',
        'image' => 'https://via.placeholder.com/200?text=Signature'
    ],
    [
        'name' => 'Slow Brew Cold Coffee',
        'description' => 'Smooth body and rich chocolate undertones.',
        'image' => 'https://via.placeholder.com/200?text=Cold+Coffee'
    ]
];
include __DIR__ . '/header.php';
?>

    <main>
        <section class="hero container">
            <div class="hero-card">
                <h2>Crafted Coffee Moments, Daily</h2>
                <p>Welcome to <?php echo htmlspecialchars($site_name); ?>. Discover our bean philosophy, then visit the shop to build your coffee bag.</p>
                <a class="btn hero-btn" href="<?php echo htmlspecialchars($shop_url); ?>">Explore Shop</a>
            </div>
        </section>

        <section class="products container">
            <h2 class="section-title">Home Highlights</h2>
            <div class="product-grid">
                <?php foreach ($featured as $item): ?>
                    <article class="product-card">
                        <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                        <div class="product-content">
                            <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                            <p class="description"><?php echo htmlspecialchars($item['description']); ?></p>
                            <a class="btn" href="<?php echo htmlspecialchars($shop_url); ?>">Shop This Coffee</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="container testimonials">
            <h2 class="section-title">What Customers Say</h2>
            <div class="testimonial-grid">
                <article class="testimonial-card">
                    <p>"The espresso has real depth and zero bitterness. This is my daily ritual now."</p>
                    <strong>- Maya P.</strong>
                </article>
                <article class="testimonial-card">
                    <p>"Fast ordering, beautiful packaging, and flavors that actually match the description."</p>
                    <strong>- Jordan K.</strong>
                </article>
                <article class="testimonial-card">
                    <p>"Cold brew is unbelievably smooth. I reorder every week without fail."</p>
                    <strong>- Leon T.</strong>
                </article>
            </div>
        </section>

        <section class="container newsletter-card">
            <h2 class="section-title">Join the Roast Letter</h2>
            <p>Get new bean drops, brew tips, and limited offers once a week.</p>
            <form id="newsletter-form" class="newsletter-form">
                <input id="newsletter-email" type="email" placeholder="you@example.com" required>
                <button type="submit" class="btn">Subscribe</button>
            </form>
            <p id="newsletter-message" class="coupon-message"></p>
        </section>
    </main>

    <?php include __DIR__ . '/footer.php'; ?>
    <script src="<?php echo htmlspecialchars($theme_url); ?>/script.js"></script>
</body>
</html>
