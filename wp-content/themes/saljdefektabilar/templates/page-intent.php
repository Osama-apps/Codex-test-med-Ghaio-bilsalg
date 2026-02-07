<?php
/*
Template Name: Intent-sida
*/
get_header();
?>
<section class="section">
    <div class="container">
        <h1><?php the_title(); ?></h1>
        <p>Vill du sälja en bil som inte längre fungerar? Vi gör det enkelt att få ett rättvist bud utan krångel.</p>
        <p>Skicka in registreringsnummer och bilens skick så återkommer vi snabbt med ett seriöst bud.</p>
        <div class="steps">
            <div class="card">
                <h2>Gratis värdering</h2>
                <p>Du får ett bud som speglar bilens skick och aktuellt marknadsläge.</p>
            </div>
            <div class="card">
                <h2>Gratis hämtning</h2>
                <p>Vi hämtar bilen där den står, oavsett om den går att köra.</p>
            </div>
            <div class="card">
                <h2>Trygg betalning</h2>
                <p>Betalning via Swish eller banköverföring när bilen hämtas.</p>
            </div>
        </div>
    </div>
</section>
<section class="section light">
    <div class="container">
        <h2>Få ett bud direkt</h2>
        <?php get_template_part('template-parts/lead-form'); ?>
    </div>
</section>
<?php
get_footer();
