<?php
/*
Template Name: Kontakt
*/
get_header();
?>
<section class="section">
    <div class="container contact-grid">
        <div>
            <h1>Kontakt</h1>
            <p>Behöver du hjälp eller vill du prata med oss direkt? Vi finns här varje dag.</p>
            <ul class="contact-list">
                <li><strong>E-post:</strong> support@saljdefektabilar.se</li>
                <li><strong>Telefon:</strong> 08-123 45 67</li>
                <li><strong>Öppettider:</strong> Alla dagar 08:00–20:00</li>
            </ul>
        </div>
        <div>
            <h2>Be om ett bud</h2>
            <?php get_template_part('template-parts/lead-form'); ?>
        </div>
    </div>
</section>
<?php
get_footer();
