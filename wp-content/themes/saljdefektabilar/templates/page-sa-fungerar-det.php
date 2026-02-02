<?php
/*
Template Name: Så fungerar det
*/
get_header();
?>
<section class="section">
    <div class="container">
        <h1>Så fungerar det</h1>
        <p>Vi gör det enkelt att sälja en defekt bil utan krångel och utan annonser.</p>
        <div class="steps">
            <div class="card">
                <h2>1. Skicka in uppgifter</h2>
                <p>Fyll i registreringsnummer, postnummer och bilens skick så får vi underlag direkt.</p>
            </div>
            <div class="card">
                <h2>2. Vi återkommer snabbt</h2>
                <p>Du får ett seriöst bud baserat på bilens skick och marknadsläge.</p>
            </div>
            <div class="card">
                <h2>3. Hämtning och betalning</h2>
                <p>Vi hämtar bilen gratis, ofta samma dag, och betalar via Swish eller bank.</p>
            </div>
        </div>
        <div class="callout">
            <h3>Tryggt ägarbyte</h3>
            <p>Vi hjälper dig hela vägen med ägarbyte, försäkring och dokumentation.</p>
        </div>
    </div>
</section>
<section class="section light">
    <div class="container">
        <h2>Få ditt bud idag</h2>
        <?php get_template_part('template-parts/lead-form'); ?>
    </div>
</section>
<?php
get_footer();
