<?php

if (!defined('ABSPATH')) {
    exit;
}

// Theme setup
function sdab_theme_setup()
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    register_nav_menus([
        'primary' => __('Huvudmeny', 'saljdefektabilar'),
        'footer' => __('Sidfot', 'saljdefektabilar'),
    ]);
}
add_action('after_setup_theme', 'sdab_theme_setup');

// Enqueue assets
function sdab_enqueue_assets()
{
    $theme_version = wp_get_theme()->get('Version');
    wp_enqueue_style('sdab-main', get_template_directory_uri() . '/assets/css/main.css', [], $theme_version);
    wp_enqueue_script('sdab-main', get_template_directory_uri() . '/assets/js/main.js', [], $theme_version, true);
}
add_action('wp_enqueue_scripts', 'sdab_enqueue_assets');

// Lead recipient - can be overridden with define('SDAB_LEAD_RECIPIENT', 'mail@domain.se');
if (!defined('SDAB_LEAD_RECIPIENT')) {
    define('SDAB_LEAD_RECIPIENT', get_option('admin_email'));
}

// Lead form handler
function sdab_handle_lead_form()
{
    if (!isset($_POST['sdab_lead_nonce']) || !wp_verify_nonce($_POST['sdab_lead_nonce'], 'sdab_lead_submit')) {
        wp_safe_redirect(home_url('/tack/?lead=fail'));
        exit;
    }

    // Honeypot check
    if (!empty($_POST['sdab_hp'])) {
        wp_safe_redirect(home_url('/tack/?lead=fail'));
        exit;
    }

    $required_fields = ['regnr', 'postort', 'mobil', 'skick', 'consent'];
    foreach ($required_fields as $field) {
        if (empty($_POST[$field])) {
            wp_safe_redirect(home_url('/tack/?lead=fail'));
            exit;
        }
    }

    $regnr = sanitize_text_field(wp_unslash($_POST['regnr'] ?? ''));
    $postort = sanitize_text_field(wp_unslash($_POST['postort'] ?? ''));
    $mobil = sanitize_text_field(wp_unslash($_POST['mobil'] ?? ''));
    $email = sanitize_email(wp_unslash($_POST['email'] ?? ''));
    $skick = sanitize_text_field(wp_unslash($_POST['skick'] ?? ''));
    $beskrivning = sanitize_textarea_field(wp_unslash($_POST['beskrivning'] ?? ''));

    $timestamp = current_time('mysql');
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'okänd';
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'okänd';

    $subject = 'Nytt lead från saljdefektabilar.se';
    $message = "Nytt lead inkom\n\n";
    $message .= "Registreringsnummer: {$regnr}\n";
    $message .= "Postnummer/Ort: {$postort}\n";
    $message .= "Mobilnummer: {$mobil}\n";
    $message .= "E-post: " . ($email ? $email : 'Ej angiven') . "\n";
    $message .= "Bilens skick: {$skick}\n";
    $message .= "Beskrivning: " . ($beskrivning ? $beskrivning : 'Ej angiven') . "\n\n";
    $message .= "Tid: {$timestamp}\n";
    $message .= "IP: {$ip}\n";
    $message .= "User Agent: {$user_agent}\n";

    $headers = ['Content-Type: text/plain; charset=UTF-8'];
    if (!empty($email)) {
        $headers[] = 'Reply-To: ' . $email;
    }

    // Tip: Install WP Mail SMTP for reliable delivery.
    $sent = wp_mail(SDAB_LEAD_RECIPIENT, $subject, $message, $headers);

    if ($sent) {
        wp_safe_redirect(home_url('/tack/?lead=ok'));
        exit;
    }

    wp_safe_redirect(home_url('/tack/?lead=fail'));
    exit;
}
add_action('admin_post_nopriv_sdab_lead', 'sdab_handle_lead_form');
add_action('admin_post_sdab_lead', 'sdab_handle_lead_form');
