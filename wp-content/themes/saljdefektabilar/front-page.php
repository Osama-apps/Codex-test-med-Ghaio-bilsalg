<?php
get_header();
?>
<section class="hero">
    <div class="container hero-inner">
        <div class="hero-copy">
            <p class="eyebrow">Sälj defekt bil utan krångel</p>
            <h1>Få ett rättvist bud på din defekta bil – snabbt, tryggt och utan prut.</h1>
            <p>Slipp annonser, skambud och folk som inte dyker upp. Vi ger dig ett seriöst bud online och hämtar bilen gratis – ofta samma dag.</p>
            <div class="hero-actions">
                <a class="btn btn-primary" href="#lead-form">Få gratis bud</a>
                <a class="btn btn-secondary" href="<?php echo esc_url(home_url('/sa-fungerar-det/')); ?>">Så fungerar det</a>
            </div>
            <div class="trust-badges">
                <span>Gratis värdering</span>
                <span>Gratis hämtning</span>
                <span>Betalning via Swish/bank</span>
                <span>Vi hjälper med ägarbyte</span>
            </div>
        </div>
        <div class="hero-form" id="lead-form">
            <h2>Få ditt bud på 1 minut</h2>
            <?php get_template_part('template-parts/lead-form'); ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header">
            <h2>Så fungerar det</h2>
            <p>En trygg process som tar bort stressen när bilen inte längre fungerar.</p>
        </div>
        <div class="steps">
            <div class="card">
                <h3>1. Skicka in uppgifter</h3>
                <p>Fyll i formuläret med registreringsnummer och bilens skick – det tar under en minut.</p>
            </div>
            <div class="card">
                <h3>2. Få ett seriöst bud</h3>
                <p>Vi återkommer snabbt med ett marknadsbaserat bud utan prut och dolda avgifter.</p>
            </div>
            <div class="card">
                <h3>3. Gratis hämtning och betalning</h3>
                <p>Vi hämtar bilen där den står och betalar via Swish eller banköverföring.</p>
            </div>
        </div>
    </div>
</section>

<section class="section dark">
    <div class="container">
        <div class="section-header">
            <h2>Vi köper alla typer av defekta bilar</h2>
            <p>Motorfel, växellåda, krockskada eller körförbud – vi hjälper dig vidare.</p>
        </div>
        <div class="pill-grid">
            <span>Startar inte</span>
            <span>Motorfel</span>
            <span>Växellåda/drivlina</span>
            <span>Krockskada</span>
            <span>Avställd</span>
            <span>Obesiktad</span>
            <span>Dödsbo</span>
            <span>Annat problem</span>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header">
            <h2>Varför sälja till oss?</h2>
        </div>
        <div class="features">
            <div class="card">
                <h3>Slipp krångel</h3>
                <p>Inga annonser, inga konstiga frågor och inga köpare som backar ur.</p>
            </div>
            <div class="card">
                <h3>Trygg affär</h3>
                <p>Vi sköter ägarbyte och dokumentation så att allt blir korrekt.</p>
            </div>
            <div class="card">
                <h3>Snabbt avslut</h3>
                <p>Vi kan ofta hämta bilen och betala samma dag.</p>
            </div>
        </div>
    </div>
</section>

<section class="section light">
    <div class="container">
        <div class="section-header">
            <h2>Omdömen</h2>
            <p>Äkta röster från kunder. <small>(Plats­hållare, byt ut vid lansering.)</small></p>
        </div>
        <div class="testimonials">
            <blockquote>
                <p>“Smidigt från start till slut. Jag slapp allt strul.”</p>
                <cite>— Anna, Stockholm</cite>
            </blockquote>
            <blockquote>
                <p>“Fick ett seriöst bud och bilen hämtades samma kväll.”</p>
                <cite>— Johan, Malmö</cite>
            </blockquote>
            <blockquote>
                <p>“Tydligt och tryggt. Ägarbytet var klart direkt.”</p>
                <cite>— Sara, Uppsala</cite>
            </blockquote>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header">
            <h2>Hitta rätt sida för din situation</h2>
            <p>Utforska våra guider för olika bilproblem och orter.</p>
        </div>
        <div class="link-grid">
            <a href="<?php echo esc_url(home_url('/salj-defekt-bil/')); ?>">Sälj defekt bil</a>
            <a href="<?php echo esc_url(home_url('/salj-trasig-bil/')); ?>">Sälj trasig bil</a>
            <a href="<?php echo esc_url(home_url('/salj-skadad-bil/')); ?>">Sälj skadad bil</a>
            <a href="<?php echo esc_url(home_url('/salj-bil-som-inte-startar/')); ?>">Sälj bil som inte startar</a>
            <a href="<?php echo esc_url(home_url('/salj-krockad-bil/')); ?>">Sälj krockad bil</a>
            <a href="<?php echo esc_url(home_url('/salj-avstalld-bil/')); ?>">Sälj avställd bil</a>
            <a href="<?php echo esc_url(home_url('/salj-obesiktad-bil/')); ?>">Sälj obesiktad bil</a>
            <a href="<?php echo esc_url(home_url('/salj-bil-fran-dodsbo/')); ?>">Sälj bil från dödsbo</a>
            <a href="<?php echo esc_url(home_url('/stockholm/')); ?>">Sälj bil i Stockholm</a>
            <a href="<?php echo esc_url(home_url('/goteborg/')); ?>">Sälj bil i Göteborg</a>
            <a href="<?php echo esc_url(home_url('/malmo/')); ?>">Sälj bil i Malmö</a>
        </div>
    </div>
</section>

<section class="section cta">
    <div class="container cta-inner">
        <div>
            <h2>Klar att få ett bud?</h2>
            <p>Fyll i formuläret så kontaktar vi dig med ett tryggt och tydligt bud.</p>
        </div>
        <a class="btn btn-primary" href="#lead-form">Få gratis bud</a>
    </div>
</section>
<?php
get_footer();
