<?php
$post_title_value = function_exists('single_post_title') ? single_post_title('', false) : 'Post';
$page_title = $post_title_value !== '' ? $post_title_value : 'Post';
$page_heading = 'Article';
$current_page = '';
include __DIR__ . '/header.php';
?>

    <main class="container about-page">
        <?php if (have_posts()) : ?>
            <?php while (have_posts()) : the_post(); ?>
                <article class="about-card">
                    <h2 class="section-title"><?php the_title(); ?></h2>
                    <p class="search-meta">
                        Published on <?php echo esc_html(get_the_date('F j, Y')); ?>
                    </p>

                    <?php if (has_post_thumbnail()) : ?>
                        <div class="post-image-wrap">
                            <?php the_post_thumbnail('large'); ?>
                        </div>
                    <?php endif; ?>

                    <div class="post-content">
                        <?php the_content(); ?>
                    </div>
                </article>
            <?php endwhile; ?>
        <?php else : ?>
            <article class="about-card">
                <h2 class="section-title">Post Not Found</h2>
                <p>No content was found for this page.</p>
            </article>
        <?php endif; ?>
    </main>

    <?php include __DIR__ . '/footer.php'; ?>
    <script src="<?php echo htmlspecialchars($theme_url); ?>/script.js"></script>
</body>
</html>
