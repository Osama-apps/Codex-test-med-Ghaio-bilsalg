<?php
/*
Template Name: Ortssida
*/
get_header();
?>
<section class="section">
    <div class="container">
        <h1><?php the_title(); ?></h1>
        <p>Vi hjälper dig att sälja din defekta bil i <?php the_title(); ?> med gratis hämtning och trygg betalning.</p>
        <p>Oavsett om bilen inte startar, har motorfel eller är avställd får du ett seriöst bud utan prut.</p>
        <div class="callout">
            <h2>Snabbt bud i <?php the_title(); ?></h2>
            <p>Skicka in bilens uppgifter så återkommer vi ofta inom samma dag.</p>
        </div>
    </div>
</section>
<section class="section light">
    <div class="container">
        <h2>Få gratis bud</h2>
        <?php get_template_part('template-parts/lead-form'); ?>
    </div>
</section>
<?php
get_footer();
