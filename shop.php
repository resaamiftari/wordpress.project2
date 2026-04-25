<?php
$page_title = 'Shop';
$page_heading = 'Shop';
$current_page = 'shop';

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

$search_query = isset($_GET['q']) ? trim((string) $_GET['q']) : '';
$filtered_coffees = $coffees;

if ($search_query !== '') {
    $filtered_coffees = array_values(array_filter($coffees, function ($coffee) use ($search_query) {
        return stripos($coffee['name'], $search_query) !== false || stripos($coffee['description'], $search_query) !== false;
    }));
}

include __DIR__ . '/header.php';
?>

    <main>
        <section class="hero container">
            <div class="hero-card">
                <h2>Choose Your Coffee Lineup</h2>
                <p>Build your collection with our handcrafted favorites and seasonal classics.</p>
            </div>
        </section>

        <section class="products container">
            <?php if ($search_query !== ''): ?>
                <h2 class="section-title">Search Results for "<?php echo htmlspecialchars($search_query); ?>"</h2>
                <p class="search-meta"><?php echo count($filtered_coffees); ?> item(s) found.</p>
            <?php else: ?>
                <h2 class="section-title">All Coffees</h2>
            <?php endif; ?>

            <section class="filter-panel">
                <div class="filter-group">
                    <label for="roast-filter">Roast</label>
                    <select id="roast-filter">
                        <option value="all">All</option>
                        <option value="light">Light</option>
                        <option value="medium">Medium</option>
                        <option value="dark">Dark</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label for="sort-filter">Sort</label>
                    <select id="sort-filter">
                        <option value="featured">Featured</option>
                        <option value="price-low">Price: Low to High</option>
                        <option value="price-high">Price: High to Low</option>
                        <option value="rating-high">Top Rated</option>
                        <option value="name-asc">Name: A-Z</option>
                    </select>
                </div>
                <div class="filter-group range-group">
                    <label for="max-price">Max Price: <span id="max-price-value">$8.00</span></label>
                    <input type="range" id="max-price" min="3" max="8" step="0.1" value="8">
                </div>
                <button type="button" id="clear-filters" class="btn alt-btn">Clear Filters</button>
            </section>

            <div class="product-grid">
                <?php if (empty($filtered_coffees)): ?>
                    <article class="product-card">
                        <div class="product-content">
                            <h3>No coffee found</h3>
                            <p class="description">Try another keyword such as espresso, latte, mocha, or cold brew.</p>
                        </div>
                    </article>
                <?php endif; ?>

                <?php foreach ($filtered_coffees as $coffee): ?>
                    <article
                        class="product-card"
                        data-id="<?php echo htmlspecialchars($coffee['id']); ?>"
                        data-name="<?php echo htmlspecialchars(strtolower($coffee['name'])); ?>"
                        data-price="<?php echo number_format($coffee['price'], 2, '.', ''); ?>"
                        data-roast="<?php echo htmlspecialchars($coffee['roast']); ?>"
                        data-rating="<?php echo htmlspecialchars((string) $coffee['rating']); ?>"
                    >
                        <img src="<?php echo htmlspecialchars($coffee['image']); ?>" alt="<?php echo htmlspecialchars($coffee['name']); ?>">
                        <div class="product-content">
                            <h3><?php echo htmlspecialchars($coffee['name']); ?></h3>
                            <p class="price">$<?php echo number_format($coffee['price'], 2); ?></p>
                            <p class="coffee-meta">
                                <span><?php echo htmlspecialchars(ucfirst($coffee['roast'])); ?> Roast</span>
                                <span><?php echo htmlspecialchars($coffee['origin']); ?></span>
                                <span><?php echo htmlspecialchars((string) $coffee['rating']); ?>★</span>
                            </p>
                            <p class="description"><?php echo htmlspecialchars($coffee['description']); ?></p>
                            <div class="product-actions">
                                <button
                                    class="btn add-to-bag"
                                    type="button"
                                    data-id="<?php echo htmlspecialchars($coffee['id']); ?>"
                                    data-name="<?php echo htmlspecialchars($coffee['name']); ?>"
                                    data-price="<?php echo number_format($coffee['price'], 2, '.', ''); ?>"
                                    data-image="<?php echo htmlspecialchars($coffee['image']); ?>"
                                >
                                    Add to Bag
                                </button>
                                <button
                                    class="btn alt-btn quick-view"
                                    type="button"
                                    data-name="<?php echo htmlspecialchars($coffee['name']); ?>"
                                    data-price="<?php echo number_format($coffee['price'], 2, '.', ''); ?>"
                                    data-image="<?php echo htmlspecialchars($coffee['image']); ?>"
                                    data-description="<?php echo htmlspecialchars($coffee['description']); ?>"
                                    data-roast="<?php echo htmlspecialchars(ucfirst($coffee['roast'])); ?>"
                                    data-origin="<?php echo htmlspecialchars($coffee['origin']); ?>"
                                    data-rating="<?php echo htmlspecialchars((string) $coffee['rating']); ?>"
                                    data-intensity="<?php echo htmlspecialchars((string) $coffee['intensity']); ?>"
                                >
                                    Quick View
                                </button>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <div id="quick-view-modal" class="quick-view-modal" aria-hidden="true">
            <div class="quick-view-dialog" role="dialog" aria-modal="true" aria-label="Coffee quick view">
                <button id="close-quick-view" class="close-modal" type="button">&times;</button>
                <img id="quick-view-image" src="https://via.placeholder.com/200" alt="Coffee preview">
                <h3 id="quick-view-name">Coffee Name</h3>
                <p id="quick-view-price" class="price">$0.00</p>
                <p id="quick-view-meta" class="coffee-meta"></p>
                <p id="quick-view-description" class="description"></p>
            </div>
        </div>
    </main>

    <?php include __DIR__ . '/footer.php'; ?>
    <script src="<?php echo htmlspecialchars($theme_url); ?>/script.js"></script>
</body>
</html>
