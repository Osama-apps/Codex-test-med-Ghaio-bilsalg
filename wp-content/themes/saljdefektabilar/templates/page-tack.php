<?php
/*
Template Name: Tack
*/
get_header();
$status = isset($_GET['lead']) ? sanitize_text_field(wp_unslash($_GET['lead'])) : '';
?>
<section class="section">
    <div class="container">
        <?php if ($status === 'ok') : ?>
            <h1>Tack! Vi återkommer snart.</h1>
            <p>Vi har tagit emot din förfrågan och återkommer med ett bud så snart vi kan.</p>
        <?php else : ?>
            <h1>Oj, något gick fel</h1>
            <p>Vi kunde tyvärr inte ta emot din förfrågan. Försök igen eller kontakta oss direkt.</p>
            <a class="btn btn-primary" href="<?php echo esc_url(home_url('/kontakt/')); ?>">Kontakta oss</a>
        <?php endif; ?>
    </div>
</section>
<?php
get_footer();
