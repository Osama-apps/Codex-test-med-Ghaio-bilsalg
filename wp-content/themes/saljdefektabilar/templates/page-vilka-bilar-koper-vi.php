<?php
/*
Template Name: Vilka bilar köper vi?
*/
get_header();
?>
<section class="section">
    <div class="container">
        <h1>Vilka bilar köper vi?</h1>
        <p>Vi köper de flesta defekta, skadade eller avställda bilar – oavsett märke eller modell.</p>
        <div class="pill-grid">
            <span>Motorfel</span>
            <span>Växellådsproblem</span>
            <span>Krockskador</span>
            <span>Startar inte</span>
            <span>Avställda bilar</span>
            <span>Obesiktade bilar</span>
            <span>Dödsbon</span>
            <span>Bilar med höga mil</span>
        </div>
        <div class="callout">
            <h3>Osäker?</h3>
            <p>Skicka in bilens uppgifter så återkommer vi med ett tydligt besked.</p>
        </div>
    </div>
</section>
<section class="section light">
    <div class="container">
        <h2>Få en gratis värdering</h2>
        <?php get_template_part('template-parts/lead-form'); ?>
    </div>
</section>
<?php
get_footer();
