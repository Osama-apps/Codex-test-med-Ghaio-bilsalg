<?php
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header">
    <div class="container header-inner">
        <a class="logo" href="<?php echo esc_url(home_url('/')); ?>">
            <span class="logo-mark">SDB</span>
            <span class="logo-text">Sälj defekta bilar</span>
        </a>
        <nav class="primary-nav" aria-label="Huvudmeny">
            <?php
            wp_nav_menu([
                'theme_location' => 'primary',
                'container' => false,
                'menu_class' => 'menu',
                'fallback_cb' => '__return_false',
            ]);
            ?>
        </nav>
        <button class="nav-toggle" aria-expanded="false" aria-controls="mobile-menu">
            <span></span>
            <span></span>
            <span></span>
            <span class="sr-only">Öppna meny</span>
        </button>
        <a class="btn btn-primary header-cta" href="<?php echo esc_url(home_url('/fa-bud/')); ?>">Få gratis bud</a>
    </div>
    <div class="mobile-menu" id="mobile-menu">
        <?php
        wp_nav_menu([
            'theme_location' => 'primary',
            'container' => false,
            'menu_class' => 'menu',
            'fallback_cb' => '__return_false',
        ]);
        ?>
        <a class="btn btn-primary" href="<?php echo esc_url(home_url('/fa-bud/')); ?>">Få gratis bud</a>
    </div>
</header>
<main class="site-main">
