<?php
$page_title = 'About Us';
$page_heading = 'About Us';
$current_page = 'about';
$search_query = '';

include get_theme_file_path('/header.php');
?>

<main class="container">
    <div class="about-card">
        <h2>Our Story</h2>
        <p>Roast & Ritual was born from a simple belief: coffee is more than a beverage—it's a ritual. We partner with sustainable farms across the globe to source the finest beans, then carefully roast them in small batches to bring out unique flavors and aromas.</p>
        <p>Every cup tells a story of craftsmanship, passion, and respect for the tradition of coffee making.</p>
    </div>

    <div class="about-grid">
        <div class="about-item">
            <h3>Bean Selection</h3>
            <p>We work directly with farmers and co-operatives to select the highest quality, ethically-sourced beans. Every origin is chosen for its unique flavor profile.</p>
        </div>
        <div class="about-item">
            <h3>Roasting Style</h3>
            <p>Small-batch roasting allows us to perfect each blend. From light fruity notes to deep chocolate undertones, our roasters are masters of their craft.</p>
        </div>
        <div class="about-item">
            <h3>Customer Experience</h3>
            <p>We believe in transparency and education. Whether you're a casual drinker or a coffee connoisseur, we're here to guide your perfect brew.</p>
        </div>
    </div>
</main>

<?php include get_theme_file_path('/footer.php'); ?>
