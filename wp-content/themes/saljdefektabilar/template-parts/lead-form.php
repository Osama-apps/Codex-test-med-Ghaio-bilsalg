<form class="lead-form" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post">
    <input type="hidden" name="action" value="sdab_lead">
    <?php wp_nonce_field('sdab_lead_submit', 'sdab_lead_nonce'); ?>
    <input type="text" name="sdab_hp" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true">

    <div class="form-grid">
        <label>
            <span>Registreringsnummer*</span>
            <input type="text" name="regnr" required placeholder="ABC123">
        </label>
        <label>
            <span>Postnummer/Ort*</span>
            <input type="text" name="postort" required placeholder="123 45 Stockholm">
        </label>
        <label>
            <span>Mobilnummer*</span>
            <input type="tel" name="mobil" required placeholder="070 123 45 67">
        </label>
        <label>
            <span>E-post</span>
            <input type="email" name="email" placeholder="namn@mail.se">
        </label>
        <label>
            <span>Bilens skick*</span>
            <select name="skick" required>
                <option value="">Välj alternativ</option>
                <option value="Startar inte">Startar inte</option>
                <option value="Motorfel">Motorfel</option>
                <option value="Växellåda/drivlina">Växellåda/drivlina</option>
                <option value="Krockskada">Krockskada</option>
                <option value="Avställd">Avställd</option>
                <option value="Obesiktad/körförbud">Obesiktad/körförbud</option>
                <option value="Dödsbo">Dödsbo</option>
                <option value="Annat">Annat</option>
            </select>
        </label>
        <label class="full">
            <span>Beskriv felet kort (valfritt)</span>
            <textarea name="beskrivning" rows="3" placeholder="Kort beskrivning av felet"></textarea>
        </label>
    </div>

    <label class="consent">
        <input type="checkbox" name="consent" value="1" required>
        <span>Jag godkänner att ni behandlar mina uppgifter enligt <a href="<?php echo esc_url(home_url('/integritetspolicy/')); ?>">integritetspolicyn</a>.</span>
    </label>

    <button type="submit" class="btn btn-primary">Få gratis bud</button>
    <p class="form-note">Genom att skicka in förfrågan får du ett kostnadsfritt bud utan förpliktelser.</p>
</form>
