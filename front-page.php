<?php
$page_title = 'Home';
$page_heading = '';
$current_page = 'home';
$search_query = '';

include get_theme_file_path('/header.php');

// Get featured coffees (first 3)
$featured = [];
$coffee_posts = get_posts([
    'post_type' => 'rr_coffee',
    'numberposts' => 3,
    'orderby' => 'date',
    'order' => 'DESC',
]);

if (!empty($coffee_posts)) {
    foreach ($coffee_posts as $post) {
        $featured[] = [
            'id' => 'coffee-' . $post->ID,
            'name' => $post->post_title,
            'price' => (float) get_post_meta($post->ID, '_rr_price', true) ?: 4.50,
            'description' => wp_strip_all_tags($post->post_content) ?: 'Premium coffee',
            'image' => get_the_post_thumbnail_url($post->ID) ?: 'https://via.placeholder.com/200?text=' . urlencode($post->post_title),
            'roast' => get_post_meta($post->ID, '_rr_roast', true) ?: 'medium',
            'origin' => get_post_meta($post->ID, '_rr_origin', true) ?: 'Unknown',
            'rating' => (float) get_post_meta($post->ID, '_rr_rating', true) ?: 4.5,
            'intensity' => (int) get_post_meta($post->ID, '_rr_intensity', true) ?: 3
        ];
    }
}
?>

<main class="container">
    <section class="hero">
        <div class="hero-content">
            <h2 style="font-size: 3em; color: var(--coffee-900); margin: 0 0 20px 0;">Freshly Roasted</h2>
            <p style="font-size: 1.2em; color: var(--text); margin: 0 0 30px 0;">Discover the art and ritual of exceptional coffee.</p>
            <a href="<?php echo esc_url(get_page_link(get_page_by_path('shop'))); ?>" class="btn btn-primary">Shop Our Selection</a>
        </div>
    </section>

    <section class="featured-section">
        <h2>Featured Coffees</h2>
        <div class="product-grid">
            <?php if (!empty($featured)): ?>
                <?php foreach ($featured as $coffee): ?>
                    <div class="product-card" data-id="<?php echo esc_attr($coffee['id']); ?>" data-name="<?php echo esc_attr($coffee['name']); ?>" data-price="<?php echo esc_attr($coffee['price']); ?>" data-roast="<?php echo esc_attr($coffee['roast']); ?>" data-rating="<?php echo esc_attr($coffee['rating']); ?>" data-image="<?php echo esc_attr($coffee['image']); ?>" data-description="<?php echo esc_attr($coffee['description']); ?>" data-origin="<?php echo esc_attr($coffee['origin']); ?>" data-intensity="<?php echo esc_attr($coffee['intensity']); ?>">
                        <img src="<?php echo esc_url($coffee['image']); ?>" alt="<?php echo esc_attr($coffee['name']); ?>" class="product-image">
                        <h3><?php echo esc_html($coffee['name']); ?></h3>
                        <p class="product-roast"><?php echo esc_html(ucfirst($coffee['roast'])); ?> Roast</p>
                        <p class="product-origin"><?php echo esc_html($coffee['origin']); ?></p>
                        <p class="product-rating">★ <?php echo esc_html(number_format($coffee['rating'], 1)); ?></p>
                        <p class="product-price">$<?php echo esc_html(number_format($coffee['price'], 2)); ?></p>
                        <div class="product-actions">
                            <button class="btn btn-primary add-to-bag" data-id="<?php echo esc_attr($coffee['id']); ?>" data-name="<?php echo esc_attr($coffee['name']); ?>" data-price="<?php echo esc_attr($coffee['price']); ?>">Add to Bag</button>
                            <button class="btn btn-secondary quick-view" data-id="<?php echo esc_attr($coffee['id']); ?>" data-name="<?php echo esc_attr($coffee['name']); ?>" data-price="<?php echo esc_attr($coffee['price']); ?>" data-image="<?php echo esc_attr($coffee['image']); ?>" data-description="<?php echo esc_attr($coffee['description']); ?>" data-roast="<?php echo esc_attr($coffee['roast']); ?>" data-origin="<?php echo esc_attr($coffee['origin']); ?>" data-rating="<?php echo esc_attr($coffee['rating']); ?>" data-intensity="<?php echo esc_attr($coffee['intensity']); ?>">Quick View</button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="empty-state">No featured coffees yet. Add some from the Coffees menu!</p>
            <?php endif; ?>
        </div>
    </section>

    <section class="testimonials">
        <h2>What Our Customers Say</h2>
        <div class="testimonial-grid">
            <div class="testimonial-card">
                <p>"The best coffee I've had in years. Fresh, flavorful, and delivered right to my door."</p>
                <p class="customer-name">— Sarah M.</p>
            </div>
            <div class="testimonial-card">
                <p>"Roast & Ritual helped me discover my favorite roast. The quality is unmatched."</p>
                <p class="customer-name">— James T.</p>
            </div>
            <div class="testimonial-card">
                <p>"I love knowing exactly where my coffee comes from. True craftsmanship!"</p>
                <p class="customer-name">— Emma R.</p>
            </div>
        </div>
    </section>

    <section class="newsletter">
        <div class="newsletter-card">
            <h2>Join Our Coffee Community</h2>
            <p>Get exclusive blends, brewing tips, and roasting stories delivered to your inbox.</p>
            <form id="newsletter-form" class="newsletter-form">
                <input type="email" id="newsletter-email" name="email" placeholder="Enter your email..." required>
                <button type="submit" class="btn btn-primary">Subscribe</button>
            </form>
            <div id="newsletter-message" style="margin-top: 10px; display: none; color: var(--cream-100);"></div>
        </div>
    </section>
</main>

<!-- Quick View Modal -->
<div id="quick-view-modal" class="modal" aria-hidden="true">
    <div class="modal-content">
        <button id="close-quick-view" class="modal-close" aria-label="Close modal">&times;</button>
        <div class="quick-view-inner">
            <img id="quick-view-image" src="" alt="Product image" class="quick-view-image">
            <div class="quick-view-details">
                <h2 id="quick-view-name"></h2>
                <p id="quick-view-price" class="quick-view-price"></p>
                <div id="quick-view-meta" class="quick-view-meta"></div>
                <p id="quick-view-description" class="quick-view-description"></p>
                <button class="btn btn-primary" id="quick-view-add-to-bag">Add to Bag</button>
            </div>
        </div>
    </div>
</div>

<?php include get_theme_file_path('/footer.php'); ?>
