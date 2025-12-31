<?php
$front_id = (int) get_option( 'page_on_front' );

$footer_support_title  = get_field( 'footer_support_title', $front_id );
$footer_support_text   = get_field( 'footer_support_text', $front_id );

$footer_email_label    = get_field( 'footer_email_label', $front_id );
$footer_email_value    = get_field( 'footer_email_value', $front_id );
$footer_email_link     = get_field( 'footer_email_link', $front_id );
$footer_email_icon     = get_field( 'footer_email_icon', $front_id );

$footer_telegram_label = get_field( 'footer_telegram_label', $front_id );
$footer_telegram_value = get_field( 'footer_telegram_value', $front_id );
$footer_telegram_link  = get_field( 'footer_telegram_link', $front_id );
$footer_telegram_icon  = get_field( 'footer_telegram_icon', $front_id );

$footer_social_title   = get_field( 'footer_social_title', $front_id );
$footer_fb             = get_field( 'footer_social_facebook', $front_id );
$footer_fb_icon        = get_field( 'footer_social_facebook_icon', $front_id );
$footer_tw             = get_field( 'footer_social_twitter', $front_id );
$footer_tw_icon        = get_field( 'footer_social_twitter_icon', $front_id );
$footer_tg             = get_field( 'footer_social_telegram', $front_id );
$footer_tg_icon        = get_field( 'footer_social_telegram_icon', $front_id );
?>

<footer class="cw-footer">

    <?php if ( $footer_support_title || $footer_support_text ) : ?>
        <section class="cw-footer__support">
            <div class="cw-container cw-footer__support-inner">

                <div class="cw-footer__support-col cw-footer__support-col--left">
                    <?php if ( $footer_support_title ) : ?>
                        <h2 class="cw-footer__support-title">
                            <?php echo esc_html( $footer_support_title ); ?>
                        </h2>
                    <?php endif; ?>

                    <?php if ( $footer_support_text ) : ?>
                        <div class="cw-footer__support-text">
                            <?php echo wp_kses_post( $footer_support_text ); ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="cw-footer__support-col cw-footer__support-col--contacts">

                    <?php if ( $footer_email_value ) : ?>
                        <div class="cw-footer__contact">
                            <?php if ( $footer_email_icon ) : ?>
                                 <a class="cw-footer__contact-main"
                                   href="<?php echo esc_url( 'mailto:' . $footer_email_link ); ?>">
                                    <div class="cw-footer__contact-icon">
                                        <img src="<?php echo esc_url( $footer_email_icon['url'] ); ?>"
                                             alt="<?php echo esc_attr( $footer_email_icon['alt'] ?: 'Email' ); ?>">
                                    </div>
                                 </a>
                            <?php endif; ?>

                            <div class="cw-footer__contact-body">
                                <a class="cw-footer__contact-main"
                                   href="<?php echo esc_url( 'mailto:' . $footer_email_link ); ?>">
                                    <?php echo esc_html( $footer_email_value ); ?>
                                </a>
                                <?php if ( $footer_email_label ) : ?>
                                    <div class="cw-footer__contact-label">
                                        <?php echo esc_html( $footer_email_label ); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ( $footer_telegram_value ) : ?>
                        <div class="cw-footer__contact">
                            <?php if ( $footer_telegram_icon ) : ?>
		                            <a class="cw-footer__contact-main"
		                               href="<?php echo esc_url( $footer_telegram_link ?: '#' ); ?>">
		                                <div class="cw-footer__contact-icon">
                                        <img src="<?php echo esc_url( $footer_telegram_icon['url'] ); ?>"
                                             alt="<?php echo esc_attr( $footer_telegram_icon['alt'] ?: 'Telegram' ); ?>">
                                    </div>
		                            </a>
                            <?php endif; ?>

                            <div class="cw-footer__contact-body">
                                <a class="cw-footer__contact-main"
                                   href="<?php echo esc_url( $footer_telegram_link ?: '#' ); ?>">
                                    <?php echo esc_html( $footer_telegram_value ); ?>
                                </a>
                                <?php if ( $footer_telegram_label ) : ?>
                                    <div class="cw-footer__contact-label">
                                        <?php echo esc_html( $footer_telegram_label ); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                </div>

                <div class="cw-footer__support-col cw-footer__support-col--social">
                    <?php if ( $footer_social_title ) : ?>
                        <h3 class="cw-footer__social-title">
                            <?php echo esc_html( $footer_social_title ); ?>
                        </h3>
                    <?php endif; ?>

                    <div class="cw-footer__social-list">
                        <?php if ( $footer_fb_icon ) : ?>
                            <a href="<?php echo esc_url( $footer_fb ); ?>"
                               class="cw-footer__social-item"
                               target="_blank" rel="noreferrer">
                                <img src="<?php echo esc_url( $footer_fb_icon['url'] ); ?>"
                                     alt="<?php echo esc_attr( $footer_fb_icon['alt'] ?: 'Facebook' ); ?>">
                            </a>
                        <?php endif; ?>

                        <?php if ( $footer_tw_icon ) : ?>
                            <a href="<?php echo esc_url( $footer_tw ); ?>"
                               class="cw-footer__social-item"
                               target="_blank" rel="noreferrer">
                                <img src="<?php echo esc_url( $footer_tw_icon['url'] ); ?>"
                                     alt="<?php echo esc_attr( $footer_tw_icon['alt'] ?: 'Twitter' ); ?>">
                            </a>
                        <?php endif; ?>

                        <?php if ( $footer_tg_icon ) : ?>
                            <a href="<?php echo esc_url( $footer_tg ); ?>"
                               class="cw-footer__social-item"
                               target="_blank" rel="noreferrer">
                                <img src="<?php echo esc_url( $footer_tg_icon['url'] ); ?>"
                                     alt="<?php echo esc_attr( $footer_tg_icon['alt'] ?: 'Telegram' ); ?>">
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

            </div>
        </section>
    <?php endif; ?>

    <section class="cw-footer__bottom">
        <div class="cw-container cw-footer__bottom-inner">

            <nav class="cw-footer__nav" aria-label="<?php esc_attr_e( 'Footer navigation', 'cryptowallet' ); ?>">
                <?php
                wp_nav_menu( [
                    'theme_location' => 'footer',
                    'container'      => false,
                    'menu_class'     => 'cw-footer__menu',
                    'fallback_cb'    => false,
                ] );
                ?>
            </nav>

            <div class="cw-footer__copy">
                &copy; <?php echo date( 'Y' ); ?> CryptoWallet. All rights reserved.
            </div>

        </div>
    </section>

<?php wp_footer(); ?>
</footer>
</body>
</html>
