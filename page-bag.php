<?php
$page_title = 'Shopping Bag';
$page_heading = 'Your Bag';
$current_page = 'bag';
$search_query = '';

include get_theme_file_path('/header.php');
?>

<main class="container">
    <section class="bag-section">
        <div class="bag-empty" id="bag-empty">
            <p>Your bag is empty. <a href="<?php echo esc_url(get_page_link(get_page_by_path('shop'))); ?>">Continue shopping</a></p>
        </div>

        <div class="bag-filled" id="bag-filled" style="display: none;">
            <table class="bag-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody id="bag-items"></tbody>
            </table>

            <div class="coupon-section">
                <input type="text" id="coupon-code" placeholder="Enter coupon code...">
                <button id="apply-coupon" class="btn btn-secondary">Apply Coupon</button>
            </div>

            <div class="bag-summary">
                <div class="summary-row">
                    <span>Subtotal:</span>
                    <span id="bag-subtotal">$0.00</span>
                </div>
                <div class="summary-row">
                    <span>Discount:</span>
                    <span id="bag-discount">$0.00</span>
                </div>
                <div class="summary-row grand-total">
                    <span>Grand Total:</span>
                    <span id="bag-grand-total">$0.00</span>
                </div>
            </div>

            <div class="bag-actions">
                <a href="<?php echo esc_url(get_page_link(get_page_by_path('shop'))); ?>" class="btn btn-secondary">Continue Shopping</a>
                <button id="clear-bag" class="btn btn-outline">Clear Bag</button>
            </div>
        </div>
    </section>
</main>

<?php include get_theme_file_path('/footer.php'); ?>
