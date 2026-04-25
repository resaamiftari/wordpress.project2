<?php
$footer_site_name = isset($site_name) ? $site_name : (function_exists('get_bloginfo') ? get_bloginfo('name') : 'Roast & Ritual');
?>
<footer class="site-footer">
    <div class="container footer-inner">
        <p>&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($footer_site_name); ?>. All rights reserved.</p>
        <p class="footer-note">Freshly roasted. Carefully brewed.</p>
    </div>
</footer>
<?php if (function_exists('wp_footer')) { wp_footer(); } ?>
