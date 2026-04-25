<?php
$page_title = 'Your Bag';
$page_heading = 'Your Coffee Bag';
$current_page = 'bag';
include __DIR__ . '/header.php';
?>

    <main class="container bag-page">
        <section class="bag-card">
            <h2 class="section-title">Selected Coffees</h2>
            <div id="bag-table-wrapper" class="bag-table-wrapper">
                <table class="bag-table">
                    <thead>
                        <tr>
                            <th>Coffee</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="bag-items"></tbody>
                </table>
            </div>

            <p id="empty-bag-message" class="empty-bag-message">Your bag is empty. Add coffees from the shop page.</p>

            <div class="coupon-row">
                <input id="coupon-code" type="text" placeholder="Enter coupon (BREW10 or BEANS5)">
                <button id="apply-coupon" class="btn" type="button">Apply Coupon</button>
                <button id="clear-bag" class="btn alt-btn" type="button">Clear Bag</button>
            </div>
            <p id="coupon-message" class="coupon-message"></p>

            <div class="bag-summary">
                <p><strong>Subtotal:</strong> <span id="bag-subtotal">$0.00</span></p>
                <p><strong>Discount:</strong> <span id="bag-discount">$0.00</span></p>
                <p><strong>Grand Total:</strong> <span id="bag-grand-total">$0.00</span></p>
            </div>
        </section>
    </main>

    <?php include __DIR__ . '/footer.php'; ?>
    <script src="<?php echo htmlspecialchars($theme_url); ?>/script.js"></script>
</body>
</html>
