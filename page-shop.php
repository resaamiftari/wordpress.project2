<?php
// Page template for Shop page
// This template loads the shop.php content
$page_title = 'Shop';
$page_heading = 'Shop';
$current_page = 'shop';
$search_query = isset($_GET['q']) ? trim((string) $_GET['q']) : '';

include get_theme_file_path('/header.php');
?>

<?php
// Get coffees from WordPress posts
$coffees = [];
$coffee_posts = get_posts([
    'post_type' => 'rr_coffee',
    'numberposts' => -1,
    'orderby' => 'date',
    'order' => 'DESC',
]);

if (!empty($coffee_posts)) {
    foreach ($coffee_posts as $post) {
        $coffees[] = [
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
    $search_query_lower = strtolower($search_query);
    $filtered_coffees = array_values(array_filter($coffees, function($coffee) use ($search_query_lower) {
        return $search_query_lower === '' 
            || stripos($coffee['name'], $search_query_lower) !== false 
            || stripos($coffee['description'], $search_query_lower) !== false;
    }));
} else {
    $filtered_coffees = [];
}
?>

<main class="container">
    <section class="shop-filters">
        <div class="filter-panel">
            <div class="filter-group">
                <label for="roast-filter">Roast Level</label>
                <select id="roast-filter">
                    <option value="">All Roasts</option>
                    <option value="light">Light</option>
                    <option value="medium">Medium</option>
                    <option value="dark">Dark</option>
                </select>
            </div>
            <div class="filter-group">
                <label for="max-price">Max Price: $<span id="max-price-value">10</span></label>
                <input type="range" id="max-price" min="0" max="10" value="10" step="0.1">
            </div>
            <div class="filter-group">
                <label for="sort-filter">Sort By</label>
                <select id="sort-filter">
                    <option value="default">Featured</option>
                    <option value="price-low">Price: Low to High</option>
                    <option value="price-high">Price: High to Low</option>
                    <option value="rating-high">Rating: High to Low</option>
                    <option value="name-asc">Name: A-Z</option>
                </select>
            </div>
            <button id="clear-filters" class="btn-clear">Clear Filters</button>
        </div>
    </section>

    <?php if (!empty($filtered_coffees)): ?>
        <section class="product-grid">
            <?php foreach ($filtered_coffees as $coffee): ?>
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
        </section>
    <?php else: ?>
        <p class="empty-state">No coffees found. Try adjusting your search or filters.</p>
    <?php endif; ?>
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
