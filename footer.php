<style>
    .footer-section {
        background-color: #111111;
        color: #8d8d8d;
        font-family: 'Inter', sans-serif;
        padding-top: 60px;
        border-top: 1px solid #222;
    }
    .footer-title {
        color: #ffffff;
        font-family: 'Syncopate', sans-serif;
        font-size: 0.9rem;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 25px;
    }
    .footer-link {
        color: #8d8d8d;
        text-decoration: none;
        font-size: 0.85rem;
        transition: 0.3s;
        display: block;
        margin-bottom: 12px;
    }
    .footer-link:hover {
        color: #ffffff;
        transform: translateX(5px);
    }
    .social-icon {
        width: 35px;
        height: 35px;
        background: #222;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        color: #fff;
        margin-right: 10px;
        transition: 0.3s;
        text-decoration: none;
    }
    .social-icon:hover {
        background: #ff3e00; /* Nexlura Accent Color */
        color: #fff;
    }
    .contact-info p {
        font-size: 0.85rem;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
    }
    .contact-info i {
        color: #fff;
    }
    .copyright-bar {
        background-color: #111111;
        padding: 25px 0;
        border-top: 1px solid #222;
        margin-top: 50px;
        font-size: 0.75rem;
        letter-spacing: 1px;
    }
</style>

<footer class="footer-section">
    <div class="container">
        <div class="row gy-4">
            
            <div class="col-lg-5">
                <h5 class="footer-title">NEXLURA IMPEX</h5>
                <p class="mb-4" style="line-height: 1.8;">Nexlura is an elite performance brand. We provide professional athletes with high-quality gear designed for maximum endurance and style.</p>
                <div class="d-flex">
                    <a href="https://www.facebook.com/share/18VjS8QfsE/" target="_blank" class="social-icon"><i class="bi bi-facebook"></i></a>
                    <a href="https://www.instagram.com/nexlura_impex?igsh=aDhtdG1xdGN4b2Zj" target="_blank" class="social-icon"><i class="bi bi-instagram"></i></a>
                    <a href="https://x.com/dhelfieesports" target="_blank" class="social-icon"><i class="bi bi-twitter-x"></i></a>
                </div>
            </div>

            <div class="col-6 col-lg-2 offset-lg-1">
                <h5 class="footer-title">Shop</h5>
                <a href="shop.php" class="footer-link">All Products</a>
                <a href="shop.php?cat=performance" class="footer-link">Performance</a>
                <a href="shop.php?cat=casual" class="footer-link">Casual Wear</a>
                <a href="shop.php?cat=shoes" class="footer-link">Footwear</a>
            </div>

            <div class="col-6 col-lg-2">
                <h5 class="footer-title">Help</h5>
                <a href="track-order.php" class="footer-link">Track Order</a>
                <a href="cart.php" class="footer-link">My Cart</a>
                <a href="#" class="footer-link">Shipping Policy</a>
                <a href="login.php" class="footer-link">Account</a>
            </div>

            <div class="col-lg-2">
                <h5 class="footer-title">Contact</h5>
                <div class="contact-info">
                    <p><i class="bi bi-envelope me-2"></i> info@nexlura.com</p>
                    <p><i class="bi bi-telephone me-2"></i> +1 234 567 890</p>
                    <p><i class="bi bi-geo-alt me-2"></i> Sialkot, Pakistan</p>
                </div>
            </div>

        </div>
    </div>

    <div class="copyright-bar">
        <div class="container text-center">
            <span class="text-uppercase text-muted">© <?php echo date("Y"); ?> NEXLURA IMPEX. BUILT FOR THE ELITE.</span>
        </div>
    </div>
</footer>