<?php
?>
</main>
<footer class="site-footer">
    <div class="container footer-inner">
        <div class="footer-brand">
            <span class="logo-mark">SDB</span>
            <p>Trygg försäljning av defekta bilar i hela Sverige.</p>
        </div>
        <div class="footer-links">
            <?php
            wp_nav_menu([
                'theme_location' => 'footer',
                'container' => false,
                'menu_class' => 'menu',
                'fallback_cb' => '__return_false',
            ]);
            ?>
        </div>
        <div class="footer-contact">
            <p><strong>Snabb kontakt</strong></p>
            <p>support@saljdefektabilar.se</p>
            <p>Öppet alla dagar 08:00–20:00</p>
        </div>
    </div>
    <div class="footer-bottom">
        <p>© <?php echo esc_html(date('Y')); ?> Sälj Defekta Bilar. Alla rättigheter förbehållna.</p>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
