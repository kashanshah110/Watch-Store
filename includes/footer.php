    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <!-- Footer About -->
                <div class="footer-section">
                    <div class="footer-logo">
                        <i class="fas fa-clock"></i>
                        <span>LUXURY</span>
                        <span class="logo-gold">WATCH</span>
                    </div>
                    <p class="footer-description">
                        Discover the finest collection of luxury timepieces from world-renowned brands. Experience elegance and precision.
                    </p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="footer-section">
                    <h3 class="footer-title">Quick Links</h3>
                    <ul class="footer-links">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="shop.php">Shop</a></li>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="contact.php">Contact</a></li>
                        <li><a href="user-dashboard.php">My Account</a></li>
                    </ul>
                </div>

                <!-- Customer Service -->
                <div class="footer-section">
                    <h3 class="footer-title">Customer Service</h3>
                    <ul class="footer-links">
                        <li><a href="contact.php">FAQ</a></li>
                        <li><a href="contact.php">Shipping Info</a></li>
                        <li><a href="contact.php">Returns</a></li>
                        <li><a href="contact.php">Size Guide</a></li>
                        <li><a href="user-dashboard.php">Track Order</a></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div class="footer-section">
                    <h3 class="footer-title">Contact Us</h3>
                    <ul class="footer-contact">
                        <li>
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Jinnah Avenue, Islamabad, Pakistan</span>
                        </li>
                        <li>
                            <i class="fas fa-phone"></i>
                            <span>+92 300 1234567</span>
                        </li>
                        <li>
                            <i class="fas fa-envelope"></i>
                            <span>info@watchstore.pk</span>
                        </li>
                        <li>
                            <i class="fas fa-clock"></i>
                            <span>Mon - Sat: 10:00 AM - 9:00 PM</span>
                        </li>
                    </ul>
                </div>

                <!-- Newsletter -->
                <div class="footer-section newsletter-section">
                    <h3 class="footer-title">Newsletter</h3>
                    <p class="footer-description">Subscribe to get special offers and updates.</p>
                    <form action="newsletter.php" method="POST" class="newsletter-form">
                        <input type="email" name="email" placeholder="Enter your email" required>
                        <button type="submit">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Payment Methods -->
            <div class="footer-payment">
                <h4>Payment Methods</h4>
                <div class="payment-icons">
                    <i class="fab fa-cc-visa"></i>
                    <i class="fab fa-cc-mastercard"></i>
                    <i class="fab fa-cc-amex"></i>
                    <i class="fab fa-cc-paypal"></i>
                    <i class="fab fa-cc-apple-pay"></i>
                </div>
            </div>

            <!-- Copyright -->
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> Luxury Watch Store. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button class="back-to-top" id="backToTop">
        <i class="fas fa-arrow-up"></i>
    </button>

    <!-- JavaScript -->
    <script src="js/script.js"></script>
    <?php if(isset($extra_js)): ?>
        <script src="<?php echo $extra_js; ?>"></script>
    <?php endif; ?>
</body>
</html>
