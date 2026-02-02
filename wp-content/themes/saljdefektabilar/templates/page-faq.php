<?php
/*
Template Name: FAQ
*/
get_header();
?>
<section class="section">
    <div class="container">
        <h1>Vanliga frågor</h1>
        <div class="faq">
            <div class="faq-item">
                <h2>Hur snabbt kan ni hämta bilen?</h2>
                <p>Ofta samma dag, annars inom 1–2 dagar beroende på ort.</p>
            </div>
            <div class="faq-item">
                <h2>Behöver bilen vara besiktad?</h2>
                <p>Nej, vi köper även obesiktade bilar och bilar med körförbud.</p>
            </div>
            <div class="faq-item">
                <h2>Hur sker betalningen?</h2>
                <p>Vi betalar via Swish eller banköverföring när bilen hämtas.</p>
            </div>
            <div class="faq-item">
                <h2>Hjälper ni med ägarbyte?</h2>
                <p>Ja, vi sköter ägarbytet och guidar dig genom processen.</p>
            </div>
        </div>
    </div>
</section>
<section class="section light">
    <div class="container">
        <h2>Få svar på din bil</h2>
        <?php get_template_part('template-parts/lead-form'); ?>
    </div>
</section>
<?php
get_footer();
