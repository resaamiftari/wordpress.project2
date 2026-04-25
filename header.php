<?php
$site_name = function_exists('get_bloginfo') ? get_bloginfo('name') : 'Roast & Ritual';
$theme_url = function_exists('get_stylesheet_directory_uri') ? get_stylesheet_directory_uri() : '.';
$home_url = function_exists('home_url') ? home_url('/') : 'index.php';

// Get WordPress pages
if (function_exists('get_page_by_path')) {
    $shop_page = get_page_by_path('shop');
    $about_page = get_page_by_path('about-us');
    $bag_page = get_page_by_path('bag');
    $home_page = get_page_by_path('home');

    $shop_url = $shop_page ? get_permalink($shop_page) : $theme_url . '/shop.php';
    $about_url = $about_page ? get_permalink($about_page) : $theme_url . '/about.php';
    $bag_url = $bag_page ? get_permalink($bag_page) : $theme_url . '/bag.php';
    $home_url = $home_page ? get_permalink($home_page) : home_url('/');
} else {
    $shop_url = $theme_url . '/shop.php';
    $about_url = $theme_url . '/about.php';
    $bag_url = $theme_url . '/bag.php';
}

$page_title = isset($page_title) ? $page_title : 'Home';
$page_heading = isset($page_heading) ? $page_heading : $page_title;
$current_page = isset($current_page) ? $current_page : '';
$search_query = isset($search_query) ? $search_query : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($site_name); ?> | <?php echo htmlspecialchars($page_title); ?></title>
    <link rel="stylesheet" href="<?php echo htmlspecialchars($theme_url); ?>/style.css">
    <?php if (function_exists('wp_head')) { wp_head(); } ?>
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <div>
                <p class="eyebrow"><?php echo htmlspecialchars($site_name); ?></p>
                <h1><?php echo htmlspecialchars($page_heading); ?></h1>
            </div>
            <div class="header-actions">
                <nav class="main-nav">
                    <a href="<?php echo htmlspecialchars($home_url); ?>" class="<?php echo $current_page === 'home' ? 'active' : ''; ?>">Home</a>
                    <a href="<?php echo htmlspecialchars($shop_url); ?>" class="<?php echo $current_page === 'shop' ? 'active' : ''; ?>">Shop</a>
                    <a href="<?php echo htmlspecialchars($about_url); ?>" class="<?php echo $current_page === 'about' ? 'active' : ''; ?>">About Us</a>
                    <a href="<?php echo htmlspecialchars($bag_url); ?>" class="<?php echo $current_page === 'bag' ? 'active' : ''; ?>">Bag <span id="bag-count" class="bag-count">0</span></a>
                </nav>
                <form class="search-form" method="get" action="<?php echo htmlspecialchars($shop_url); ?>">
                    <input type="text" name="q" value="<?php echo htmlspecialchars($search_query); ?>" placeholder="Search coffee..." aria-label="Search coffee">
                    <button type="submit" class="search-btn">Search</button>
                </form>
            </div>
        </div>
    </header>
