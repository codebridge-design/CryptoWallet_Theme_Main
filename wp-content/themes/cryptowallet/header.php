<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php if ( function_exists( 'wp_body_open' ) ) {
    wp_body_open();
} ?>

<header class="cw-header">
    <div class="cw-container cw-header__inner">
				<button class="cw-header__burger" type="button" aria-controls="primary-menu" aria-expanded="false">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <div class="cw-header__logo">
            <?php if ( function_exists( 'the_custom_logo' ) && has_custom_logo() ) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="cw-header__brand">
                    <?php bloginfo( 'name' ); ?>
                </a>
            <?php endif; ?>
        </div>

        <div class="cw-header__panel">
            <nav class="cw-header__nav" aria-label="<?php esc_attr_e( 'Main navigation', 'cryptowallet' ); ?>">
                <?php
                wp_nav_menu( [
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'cw-header__menu',
                    'fallback_cb'    => false,
                ] );
                ?>
            </nav>

            <div class="cw-header__actions">
                <a href="https://t.me/cryptowallebot"
                   class="cw-button cw-button--yellow cw-header__cta">
                    <?php
                    if ( function_exists( 'pll_e' ) ) {
                        pll_e( 'Create a wallet' );
                    } else {
                        esc_html_e( 'Create a wallet', 'cryptowallet' );
                    }
                    ?>
                </a>
            </div>
        </div>

        <div class="cw-header__actions">
            <a href="https://t.me/cryptowallebot"
               class="cw-button cw-button--yellow cw-header__cta">
                <?php
                if ( function_exists( 'pll_e' ) ) {
                    pll_e( 'Create a wallet' );
                } else {
                    esc_html_e( 'Create a wallet', 'cryptowallet' );
                }
                ?>
            </a>
        </div>

    </div>
</header>
