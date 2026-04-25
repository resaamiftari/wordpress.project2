<?php
function rr_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
}
add_action('after_setup_theme', 'rr_theme_setup');

function rr_register_coffee_post_type() {
    $labels = [
        'name' => 'Coffees',
        'singular_name' => 'Coffee',
        'menu_name' => 'Coffees',
        'name_admin_bar' => 'Coffee',
        'add_new' => 'Add New',
        'add_new_item' => 'Add New Coffee',
        'new_item' => 'New Coffee',
        'edit_item' => 'Edit Coffee',
        'view_item' => 'View Coffee',
        'all_items' => 'All Coffees',
        'search_items' => 'Search Coffees',
        'not_found' => 'No coffees found.',
        'not_found_in_trash' => 'No coffees found in Trash.'
    ];

    $args = [
        'labels' => $labels,
        'public' => true,
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-coffee',
        'supports' => ['title', 'editor', 'excerpt', 'thumbnail'],
        'has_archive' => true,
        'rewrite' => ['slug' => 'coffees'],
        'menu_position' => 21
    ];

    register_post_type('rr_coffee', $args);
}
add_action('init', 'rr_register_coffee_post_type');

function rr_add_coffee_meta_box() {
    add_meta_box(
        'rr_coffee_details',
        'Coffee Details',
        'rr_render_coffee_meta_box',
        'rr_coffee',
        'normal',
        'default'
    );
}
add_action('add_meta_boxes', 'rr_add_coffee_meta_box');

function rr_render_coffee_meta_box($post) {
    wp_nonce_field('rr_save_coffee_meta', 'rr_coffee_meta_nonce');

    $price = get_post_meta($post->ID, '_rr_price', true);
    $roast = get_post_meta($post->ID, '_rr_roast', true);
    $origin = get_post_meta($post->ID, '_rr_origin', true);
    $rating = get_post_meta($post->ID, '_rr_rating', true);
    $intensity = get_post_meta($post->ID, '_rr_intensity', true);

    if ($price === '') {
        $price = '4.50';
    }
    if ($roast === '') {
        $roast = 'medium';
    }
    if ($origin === '') {
        $origin = 'Colombia';
    }
    if ($rating === '') {
        $rating = '4.5';
    }
    if ($intensity === '') {
        $intensity = '4';
    }
    ?>
    <p>
        <label for="rr_price"><strong>Price (USD)</strong></label><br>
        <input type="number" id="rr_price" name="rr_price" value="<?php echo esc_attr($price); ?>" step="0.01" min="0" style="width: 160px;">
    </p>
    <p>
        <label for="rr_roast"><strong>Roast</strong></label><br>
        <select id="rr_roast" name="rr_roast">
            <option value="light" <?php selected($roast, 'light'); ?>>Light</option>
            <option value="medium" <?php selected($roast, 'medium'); ?>>Medium</option>
            <option value="dark" <?php selected($roast, 'dark'); ?>>Dark</option>
        </select>
    </p>
    <p>
        <label for="rr_origin"><strong>Origin</strong></label><br>
        <input type="text" id="rr_origin" name="rr_origin" value="<?php echo esc_attr($origin); ?>" style="width: 260px;" placeholder="Ethiopia, Colombia...">
    </p>
    <p>
        <label for="rr_rating"><strong>Rating (0-5)</strong></label><br>
        <input type="number" id="rr_rating" name="rr_rating" value="<?php echo esc_attr($rating); ?>" step="0.1" min="0" max="5" style="width: 160px;">
    </p>
    <p>
        <label for="rr_intensity"><strong>Intensity (1-5)</strong></label><br>
        <input type="number" id="rr_intensity" name="rr_intensity" value="<?php echo esc_attr($intensity); ?>" step="1" min="1" max="5" style="width: 160px;">
    </p>
    <?php
}

function rr_save_coffee_meta($post_id) {
    if (!isset($_POST['rr_coffee_meta_nonce']) || !wp_verify_nonce($_POST['rr_coffee_meta_nonce'], 'rr_save_coffee_meta')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    if (get_post_type($post_id) !== 'rr_coffee') {
        return;
    }

    $price = isset($_POST['rr_price']) ? (float) $_POST['rr_price'] : 0;
    $roast = isset($_POST['rr_roast']) ? sanitize_text_field($_POST['rr_roast']) : 'medium';
    $origin = isset($_POST['rr_origin']) ? sanitize_text_field($_POST['rr_origin']) : '';
    $rating = isset($_POST['rr_rating']) ? (float) $_POST['rr_rating'] : 0;
    $intensity = isset($_POST['rr_intensity']) ? (int) $_POST['rr_intensity'] : 1;

    if (!in_array($roast, ['light', 'medium', 'dark'], true)) {
        $roast = 'medium';
    }

    if ($rating < 0) {
        $rating = 0;
    }
    if ($rating > 5) {
        $rating = 5;
    }

    if ($intensity < 1) {
        $intensity = 1;
    }
    if ($intensity > 5) {
        $intensity = 5;
    }

    update_post_meta($post_id, '_rr_price', number_format($price, 2, '.', ''));
    update_post_meta($post_id, '_rr_roast', $roast);
    update_post_meta($post_id, '_rr_origin', $origin);
    update_post_meta($post_id, '_rr_rating', number_format($rating, 1, '.', ''));
    update_post_meta($post_id, '_rr_intensity', $intensity);
}
add_action('save_post', 'rr_save_coffee_meta');

// Create default pages on theme activation
function rr_create_default_pages() {
    $pages = [
        ['title' => 'Shop', 'slug' => 'shop', 'template' => 'page-shop.php'],
        ['title' => 'About Us', 'slug' => 'about-us', 'template' => 'page-about.php'],
        ['title' => 'Bag', 'slug' => 'bag', 'template' => 'page-bag.php'],
    ];

    foreach ($pages as $page) {
        $existing = get_page_by_path($page['slug']);
        if (!$existing) {
            $page_id = wp_insert_post([
                'post_title' => $page['title'],
                'post_name' => $page['slug'],
                'post_content' => '',
                'post_status' => 'publish',
                'post_type' => 'page',
            ]);
            if ($page_id) {
                update_post_meta($page_id, '_wp_page_template', $page['template']);
            }
        }
    }
    
    // Set homepage
    $home = get_page_by_path('home');
    if (!$home) {
        $home_id = wp_insert_post([
            'post_title' => 'Home',
            'post_name' => 'home',
            'post_content' => '',
            'post_status' => 'publish',
            'post_type' => 'page',
        ]);
        if ($home_id) {
            update_option('page_on_front', $home_id);
            update_option('show_on_front', 'page');
        }
    } else {
        update_option('page_on_front', $home->ID);
        update_option('show_on_front', 'page');
    }
}
add_action('after_switch_theme', 'rr_create_default_pages');
// Also run on admin_init for backward compatibility
add_action('admin_init', 'rr_ensure_pages_exist');

function rr_ensure_pages_exist() {
    // Check if pages exist, if not create them
    if (!get_page_by_path('shop')) {
        rr_create_default_pages();
    }
}

// Register page templates
function rr_register_templates($templates) {
    $templates['page-shop.php'] = 'Shop - Coffee Catalog';
    $templates['page-about.php'] = 'About Us';
    $templates['page-bag.php'] = 'Shopping Bag';
    return $templates;
}
add_filter('theme_page_templates', 'rr_register_templates');
