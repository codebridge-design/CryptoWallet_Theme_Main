<?php
/**
 * Front page template
 */

get_header();
?>

<main class="cw-main">

    <?php
    // HERO SECTION
    $hero_title               = get_field( 'hero_title' );
    $hero_subtitle            = get_field( 'hero_subtitle' );
    $hero_subtitle_bullets    = get_field( 'hero_subtitle_bullets' );
    $hero_cta_label           = get_field( 'hero_cta_label' );
    $hero_cta_url             = get_field( 'hero_cta_url' );
		$hero_video               = get_field('hero_video');
    ?>

    <section class="cw-section cw-section--light cw-hero">
        <div class="cw-container cw-hero__inner">

            <div class="cw-hero__content">
                <?php if ( $hero_title ) : ?>
                    <h1 class="cw-hero__title">
                        <?php echo wp_kses_post( $hero_title ); ?>
                    </h1>
                <?php endif; ?>

                <?php if ( $hero_subtitle ) : ?>
                    <p class="cw-hero__subtitle">
                        <?php echo esc_html( $hero_subtitle ); ?>
                    </p>
                <?php endif; ?>

                <div class="cw-hero__extra desktop">
                    <?php if ( $hero_subtitle_bullets ) : ?>
                        <div class="cw-hero__list">
                            <?php echo wp_kses_post( $hero_subtitle_bullets ); ?>
                        </div>
                    <?php endif; ?>

                    <div class="cw-hero__actions">
                        <?php if ( $hero_cta_label ) : ?>

                            <?php if ( $hero_cta_url ) : ?>
                                <a href="<?php echo esc_url( $hero_cta_url ); ?>"
                                   class="cw-button cw-button--primary">
                                    <?php echo esc_html( $hero_cta_label ); ?>
                                </a>
                            <?php else : ?>
                                <button class="cw-button cw-button--primary">
                                    <?php echo esc_html( $hero_cta_label ); ?>
                                </button>
                            <?php endif; ?>

                        <?php endif; ?>
                    </div>
                </div>
            </div>

						<div class="cw-hero__visual">
                <?php if ( $hero_video ) : ?>
                    <video class="cw-hero__video"
                           autoplay
                           muted
                           loop
                           playsinline>
                        <source src="<?php echo esc_url( $hero_video['url'] ); ?>" type="video/mp4">
                    </video>
                <?php endif; ?>
            </div>
						<div class="cw-hero__extra mobile">
								<?php if ( $hero_subtitle_bullets ) : ?>
		                <div class="cw-hero__list">
		                    <?php echo wp_kses_post( $hero_subtitle_bullets ); ?>
		                </div>
		            <?php endif; ?>

		            <div class="cw-hero__actions">
			              <?php if ( $hero_cta_label ) : ?>

			                  <?php if ( $hero_cta_url ) : ?>
			                      <a href="<?php echo esc_url( $hero_cta_url ); ?>"
			                         class="cw-button cw-button--primary">
			                          <?php echo esc_html( $hero_cta_label ); ?>
			                      </a>
			                  <?php else : ?>
			                      <button class="cw-button cw-button--primary">
			                          <?php echo esc_html( $hero_cta_label ); ?>
			                      </button>
			                  <?php endif; ?>

			              <?php endif; ?>
		            </div>
						</div>
        </div>
    </section>

		<?php
    $fee_title        = get_field( 'fee_title' );
    $fee_image        = get_field( 'fee_image' );
    $fee_decor_left   = get_field( 'fee_decor_left' );
    $fee_decor_right  = get_field( 'fee_decor_right' );
    ?>

    <section class="cw-section cw-section--light cw-fee" id="fees">
				<div class="cw-fee__wrapper">
						<div class="cw-container cw-fee__inner">

                <div class="cw-fee__content">
                    <?php if ( $fee_title ) : ?>
                        <h2 class="cw-h2">
                            <?php echo esc_html( $fee_title ); ?>
                        </h2>
                    <?php endif; ?>
                </div>

                <div class="cw-fee__visual">
                    <?php if ( $fee_image ) : ?>
                        <img src="<?php echo esc_url( $fee_image['url'] ); ?>"
                             alt="<?php echo esc_attr( $fee_image['alt'] ); ?>">
                    <?php endif; ?>
                </div>

                <?php if ( $fee_decor_left ) : ?>
                    <img class="cw-fee__decor cw-fee__decor--left"
                         src="<?php echo esc_url( $fee_decor_left['url'] ); ?>"
                         alt="">
                <?php endif; ?>

                <?php if ( $fee_decor_right ) : ?>
                    <img class="cw-fee__decor cw-fee__decor--right"
                         src="<?php echo esc_url( $fee_decor_right['url'] ); ?>"
                         alt="">
                <?php endif; ?>

            </div>
				</div>
    </section>

		<?php
    $steps_section_title        = get_field( 'steps_section_title' );
    $steps_section_button_label = get_field( 'steps_section_button_label' );
    $steps_section_button_url   = get_field( 'steps_section_button_url' );

    $steps_query = new WP_Query( [
        'post_type'      => 'cw_card',
        'posts_per_page' => -1,
        'tax_query'      => [
            [
                'taxonomy' => 'cw_card_group',
                'field'    => 'slug',
                'terms'    => 'steps',
            ],
        ],
        'orderby' => 'menu_order',
        'order'   => 'ASC',
    ] );
    ?>

    <section class="cw-section cw-section--light cw-steps" id="features">
        <div class="cw-container">

            <?php if ( $steps_section_title ) : ?>
                <header class="cw-section__header cw-steps__header">
                    <h2 class="cw-h2">
                        <?php echo wp_kses_post( $steps_section_title ); ?>
                    </h2>
                </header>
            <?php endif; ?>

            <?php if ( $steps_query->have_posts() ) : ?>
                <div class="cw-grid cw-grid--2 cw-steps__grid">
                    <?php while ( $steps_query->have_posts() ) : $steps_query->the_post(); ?>

                        <?php
                        $icon        = get_field( 'card_icon' );
                        $phone_image = get_field( 'card_phone_image' );
                        ?>
                        <article class="cw-card cw-steps__card">

                            <?php if ( $icon ) : ?>
                                <div class="cw-card__icon cw-steps__icon">
                                    <img src="<?php echo esc_url( $icon['url'] ); ?>"
                                         alt="<?php echo esc_attr( $icon['alt'] ?: get_the_title() ); ?>">
                                </div>
                            <?php endif; ?>

                            <h3 class="cw-card__title cw-steps__title">
                                <?php the_title(); ?>
                            </h3>

                            <?php if ( get_the_content() ) : ?>
                                <div class="cw-card__text cw-steps__text">
                                    <?php the_content(); ?>
                                </div>
                            <?php endif; ?>

                            <?php if ( $phone_image ) : ?>
                                <div class="cw-steps__image">
                                    <img src="<?php echo esc_url( $phone_image['url'] ); ?>"
                                         alt="<?php echo esc_attr( $phone_image['alt'] ?: get_the_title() ); ?>">
                                </div>
                            <?php endif; ?>

                        </article>

                    <?php endwhile; wp_reset_postdata(); ?>
                </div>
            <?php endif; ?>

            <?php if ( $steps_section_button_label ) : ?>
                <div class="cw-steps__cta">
                    <?php if ( $steps_section_button_url ) : ?>
                        <a href="<?php echo esc_url( $steps_section_button_url ); ?>"
                           class="cw-button cw-button--primary">
                            <?php echo esc_html( $steps_section_button_label ); ?>
                        </a>
                    <?php else : ?>
                        <button class="cw-button cw-button--primary">
                            <?php echo esc_html( $steps_section_button_label ); ?>
                        </button>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

        </div>
    </section>

		<?php
    $withdraw_title  = get_field( 'withdraw_title' );
    $withdraw_text   = get_field( 'withdraw_text' );
    $withdraw_video  = get_field( 'withdraw_video' );
    ?>

    <section class="cw-section cw-withdraw" id="how-it-works">
        <div class="cw-container">
            <div class="cw-withdraw__inner">

                <div class="cw-withdraw__content">
                    <?php if ( $withdraw_title ) : ?>
                        <h2 class="cw-h2 cw-withdraw__title">
                            <?php echo wp_kses_post( $withdraw_title ); ?>
                        </h2>
                    <?php endif; ?>

                    <?php if ( $withdraw_text ) : ?>
                        <div class="cw-withdraw__text">
                            <?php echo wp_kses_post( $withdraw_text ); ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="cw-withdraw__media">
                    <?php if ( $withdraw_video ) : ?>
                        <video class="cw-withdraw__video"
                               autoplay
                               muted
                               loop
                               playsinline>
                            <source src="<?php echo esc_url( $withdraw_video['url'] ); ?>" type="video/mp4">
                        </video>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </section>

		<?php
	  $mass_section_title = get_field( 'mass_section_title' );

	  $mass_cards = new WP_Query( [
	      'post_type'      => 'cw_card',
	      'posts_per_page' => -1,
	      'tax_query'      => [
	          [
	              'taxonomy' => 'cw_card_group',
	              'field'    => 'slug',
	              'terms'    => 'mass-usecases',
	          ],
	      ],
	      'orderby' => 'menu_order',
	      'order'   => 'ASC',
	  ] );
	  ?>

	  <section class="cw-section cw-mass">
	      <div class="cw-container">

	          <?php if ( $mass_section_title ) : ?>
	              <header class="cw-mass__header">
	                  <h2 class="cw-h2">
                        <?php echo wp_kses_post( $mass_section_title ); ?>
                    </h2>
	              </header>
	          <?php endif; ?>

	          <?php if ( $mass_cards->have_posts() ) : ?>
	              <div class="cw-grid cw-grid--3 cw-mass__grid">
	                  <?php while ( $mass_cards->have_posts() ) : $mass_cards->the_post(); ?>

	                      <?php
	                      $icon        = get_field( 'card_icon' );
	                      $btn_label   = get_field( 'card_button_label' );
	                      $btn_url     = get_field( 'card_button_url' );
	                      ?>

	                      <article class="cw-card cw-mass__card">

														<div class="cw-card__wrapper">
																<?php if ( $icon ) : ?>
	                                  <div class="cw-card__icon cw-mass__icon">
	                                      <img src="<?php echo esc_url( $icon['url'] ); ?>"
	                                           alt="<?php echo esc_attr( $icon['alt'] ?: get_the_title() ); ?>">
	                                  </div>
	                              <?php endif; ?>

	                              <h3 class="cw-card__title cw-mass__title">
	                                  <?php the_content(); ?>
	                              </h3>
														</div>

	                          <?php if ( $btn_label ) : ?>
	                              <div class="cw-mass__cta">
	                                  <?php if ( $btn_url ) : ?>
	                                      <a href="<?php echo esc_url( $btn_url ); ?>"
	                                         class="cw-button cw-button--pill cw-button--yellow">
	                                          <?php echo esc_html( $btn_label ); ?>
	                                      </a>
	                                  <?php else : ?>
	                                      <button class="cw-button cw-button--pill cw-button--yellow">
	                                          <?php echo esc_html( $btn_label ); ?>
	                                      </button>
	                                  <?php endif; ?>
	                              </div>
	                          <?php endif; ?>

	                      </article>

	                  <?php endwhile; wp_reset_postdata(); ?>
	              </div>
	          <?php endif; ?>

	      </div>
	  </section>

		<?php
	  $speed_title = get_field( 'speed_title' );
	  $speed_text  = get_field( 'speed_text' );
	  $speed_image = get_field( 'speed_image' );
	  ?>

	  <section class="cw-section cw-speed">
	      <div class="cw-container">
	          <div class="cw-speed__inner">

	              <div class="cw-speed__content">
	                  <?php if ( $speed_title ) : ?>
	                      <h2 class="cw-h2 cw-speed__title">
	                          <?php echo wp_kses_post( $speed_title ); ?>
	                      </h2>
	                  <?php endif; ?>

	                  <?php if ( $speed_text ) : ?>
	                      <div class="cw-speed__text">
	                          <?php echo wp_kses_post( $speed_text ); ?>
	                      </div>
	                  <?php endif; ?>
	              </div>

	              <div class="cw-speed__media">
	                  <?php if ( $speed_image ) : ?>
	                      <img class="cw-speed__image"
	                           src="<?php echo esc_url( $speed_image['url'] ); ?>"
	                           alt="<?php echo esc_attr( $speed_image['alt'] ?: '' ); ?>">
	                  <?php endif; ?>
	              </div>

	          </div>
	      </div>
	  </section>

		<?php
    $curr_title = get_field('currencies_title');
    $curr_text  = get_field('currencies_text');
    ?>

    <section class="cw-section cw-currencies">
        <div class="cw-container">
            <div class="cw-currencies__inner">

                <?php if ($curr_title) : ?>
                    <h2 class="cw-currencies__title">
                        <?php echo wp_kses_post($curr_title); ?>
                    </h2>
                <?php endif; ?>

                <?php if ($curr_text) : ?>
                    <div class="cw-currencies__text">
                        <?php echo wp_kses_post($curr_text); ?>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </section>

		<?php
    $curr_badges_title        = get_field( 'curr_badges_title' );
    $curr_badges_button_label = get_field( 'curr_badges_button_label' );
    $curr_badges_button_url   = get_field( 'curr_badges_button_url' );

    $current_lang = function_exists( 'pll_current_language' )
        ? pll_current_language()
        : 'uk';

    $currencies = new WP_Query( [
        'post_type'      => 'cw_card',
        'posts_per_page' => -1,
        'tax_query'      => [
            [
                'taxonomy' => 'cw_card_group',
                'field'    => 'slug',
                'terms'    => 'currencies',
            ],
        ],
        'orderby' => 'menu_order',
        'order'   => 'ASC',
        'lang'    => 'all'
    ] );
    ?>

    <section class="cw-section cw-currency-badges">
        <div class="cw-container">

            <?php if ( $curr_badges_title ) : ?>
                <header class="cw-currency-badges__header">
                    <h2 class="cw-currency-badges__title">
                        <?php echo wp_kses_post( $curr_badges_title ); ?>
                    </h2>
                </header>
            <?php endif; ?>

            <?php if ( $currencies->have_posts() ) : ?>
                <div class="cw-currency-badges__grid">
                    <?php
                    while ( $currencies->have_posts() ) :
                        $currencies->the_post();
                        $post_id = get_the_ID();

                        $post_lang = function_exists( 'pll_get_post_language' )
                            ? pll_get_post_language( $post_id )
                            : $current_lang;

                        $show_all = function_exists( 'get_field' )
                            ? (bool) get_field( 'show_on_all_languages', $post_id )
                            : false;

                        if ( ! $show_all && $post_lang !== $current_lang ) {
                            continue;
                        }

                        $icon = get_field( 'card_icon', $post_id );
                        ?>
                        <div class="cw-currency-badges__item">
                            <?php if ( $icon ) : ?>
                                <span class="cw-currency-badges__icon">
                                    <img src="<?php echo esc_url( $icon['url'] ); ?>"
                                         alt="<?php echo esc_attr( $icon['alt'] ?: get_the_title() ); ?>">
                                </span>
                            <?php endif; ?>
                            <span class="cw-currency-badges__label">
                                <?php the_title(); ?>
                            </span>
                        </div>
                    <?php endwhile; wp_reset_postdata(); ?>
                </div>
            <?php endif; ?>

            <?php if ( $curr_badges_button_label ) : ?>
                <div class="cw-currency-badges__cta">
                    <?php if ( $curr_badges_button_url ) : ?>
                        <a href="<?php echo esc_url( $curr_badges_button_url ); ?>"
                           class="cw-button cw-button--primary">
                            <?php echo esc_html( $curr_badges_button_label ); ?>
                        </a>
                    <?php else : ?>
                        <button class="cw-button cw-button--primary">
                            <?php echo esc_html( $curr_badges_button_label ); ?>
                        </button>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

        </div>
    </section>

		<?php
	  $advantages_title = get_field( 'advantages_title' );

	  $advantages = new WP_Query( [
	      'post_type'      => 'cw_card',
	      'posts_per_page' => -1,
	      'tax_query'      => [
	          [
	              'taxonomy' => 'cw_card_group',
	              'field'    => 'slug',
	              'terms'    => 'advantages',
	          ],
	      ],
	      'orderby' => 'menu_order',
	      'order'   => 'ASC',
	  ] );
	  ?>

	  <section class="cw-section cw-advantages">
	      <div class="cw-container">

	          <?php if ( $advantages_title ) : ?>
	              <header class="cw-section__header cw-advantages__header">
	                  <h2 class="cw-h2 cw-advantages__title">
	                      <?php echo wp_kses_post( $advantages_title ); ?>
	                  </h2>
	              </header>
	          <?php endif; ?>

	          <?php if ( $advantages->have_posts() ) : ?>
	              <div class="cw-advantages__grid">
	                  <?php while ( $advantages->have_posts() ) : $advantages->the_post(); ?>
	                      <?php $icon = get_field( 'card_icon' ); ?>

	                      <article class="cw-card cw-advantages__card">
	                          <?php if ( $icon ) : ?>
	                              <div class="cw-card__icon cw-advantages__icon">
	                                  <img src="<?php echo esc_url( $icon['url'] ); ?>"
	                                       alt="<?php echo esc_attr( $icon['alt'] ?: '' ); ?>">
	                              </div>
	                          <?php endif; ?>

	                          <h3 class="cw-card__title cw-advantages__title">
                                <?php the_title(); ?>
                            </h3>

	                          <?php if ( get_the_content() ) : ?>
                                <div class="cw-card__text cw-advantages__text">
                                    <?php echo wp_kses_post( get_the_content() ); ?>
                                </div>
                            <?php endif; ?>
	                      </article>

	                  <?php endwhile; wp_reset_postdata(); ?>
	              </div>
	          <?php endif; ?>

	      </div>
	  </section>

		<?php
    $cta_title        = get_field('cta_title');
    $cta_text         = get_field('cta_text');
    $cta_button_label = get_field('cta_button_label');
    $cta_button_url   = get_field('cta_button_url');

    $cta_left_img  = get_field('cta_image_left');
    $cta_right_img = get_field('cta_image_right');
    ?>

    <section class="cw-section cw-cta">
        <div class="cw-container">

            <div class="cw-cta__box">

                <?php if ($cta_left_img): ?>
                    <img class="cw-cta__deco cw-cta__deco--left"
                         src="<?php echo esc_url($cta_left_img['url']); ?>"
                         alt="">
                <?php endif; ?>

                <?php if ($cta_right_img): ?>
                    <img class="cw-cta__deco cw-cta__deco--right"
                         src="<?php echo esc_url($cta_right_img['url']); ?>"
                         alt="">
                <?php endif; ?>

                <div class="cw-cta__content">

                    <?php if ($cta_title): ?>
                        <h2 class="cw-cta__title">
                            <?php echo wp_kses_post($cta_title); ?>
                        </h2>
                    <?php endif; ?>

                    <?php if ($cta_text): ?>
                        <p class="cw-cta__text">
                            <?php echo wp_kses_post($cta_text); ?>
                        </p>
                    <?php endif; ?>

                    <?php if ($cta_button_label): ?>
                        <a href="<?php echo esc_url($cta_button_url ?: '#'); ?>"
                           class="cw-button cw-button--primary">
                            <?php echo esc_html($cta_button_label); ?>
                        </a>
                    <?php endif; ?>

                </div>
            </div>

        </div>
    </section>

		<?php
    $stats = new WP_Query( [
        'post_type'      => 'cw_card',
        'posts_per_page' => -1,
        'tax_query'      => [
            [
                'taxonomy' => 'cw_card_group',
                'field'    => 'slug',
                'terms'    => 'stats',
            ],
        ],
        'orderby' => 'menu_order',
        'order'   => 'ASC',
    ] );
    ?>

    <?php if ( $stats->have_posts() ) : ?>
    <section class="cw-section cw-stats">
        <div class="cw-container">
            <div class="cw-stats__grid">
                <?php while ( $stats->have_posts() ) : $stats->the_post(); ?>
                    <?php $icon = get_field( 'card_icon' ); ?>

                    <article class="cw-stats__item">
												<div class="cw-stats__top">
														<?php if ( $icon ) : ?>
	                              <div class="cw-stats__icon">
	                                  <img src="<?php echo esc_url( $icon['url'] ); ?>"
	                                       alt="<?php echo esc_attr( $icon['alt'] ?: get_the_title() ); ?>">
	                              </div>
	                          <?php endif; ?>

	                          <div class="cw-stats__value">
	                              <?php the_title(); ?>
	                          </div>
												</div>

                        <?php if ( get_the_content() ) : ?>
                            <div class="cw-stats__text">
                                <?php echo wp_kses_post( get_the_content() ); ?>
                            </div>
                        <?php endif; ?>
                    </article>

                <?php endwhile; wp_reset_postdata(); ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <?php
    $about_intro_title = get_field( 'about_intro_title' );
    $about_intro_text  = get_field( 'about_intro_text' );
    ?>

    <?php if ( $about_intro_title || $about_intro_text ) : ?>
    <section class="cw-section cw-about-intro">
        <div class="cw-container">
            <div class="cw-about-intro__box">

                <?php if ( $about_intro_title ) : ?>
                    <div class="cw-about-intro__col cw-about-intro__col--left">
                        <h2 class="cw-about-intro__title">
                            <?php echo wp_kses_post( $about_intro_title ); ?>
                        </h2>
                    </div>
                <?php endif; ?>

                <?php if ( $about_intro_text ) : ?>
                    <div class="cw-about-intro__col cw-about-intro__col--right">
                        <div class="cw-about-intro__text">
                            <?php echo wp_kses_post( $about_intro_text ); ?>
                        </div>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </section>
    <?php endif; ?>

    <?php
    $ideal_for_title = get_field( 'ideal_for_title' );

    $ideal_for = new WP_Query( [
        'post_type'      => 'cw_card',
        'posts_per_page' => -1,
        'tax_query'      => [
            [
                'taxonomy' => 'cw_card_group',
                'field'    => 'slug',
                'terms'    => 'ideal-for',
            ],
        ],
        'orderby' => 'menu_order',
        'order'   => 'ASC',
    ] );
    ?>

    <section class="cw-section cw-ideal">
        <div class="cw-container">

            <?php if ( $ideal_for_title ) : ?>
                <header class="cw-section__header cw-ideal__header">
                    <h2 class="cw-h2 cw-ideal__title">
                        <?php echo wp_kses_post( $ideal_for_title ); ?>
                    </h2>
                </header>
            <?php endif; ?>

            <?php if ( $ideal_for->have_posts() ) : ?>
                <div class="cw-ideal__grid">
                    <?php while ( $ideal_for->have_posts() ) : $ideal_for->the_post(); ?>
                        <?php $icon = get_field( 'card_icon' ); ?>

                        <article class="cw-card cw-ideal__card">
                            <?php if ( $icon ) : ?>
                                <div class="cw-card__icon cw-ideal__icon">
                                    <img src="<?php echo esc_url( $icon['url'] ); ?>"
                                         alt="<?php echo esc_attr( $icon['alt'] ?: get_the_title() ); ?>">
                                </div>
                            <?php endif; ?>

                            <h3 class="cw-card__title cw-ideal__card-title">
                                <?php the_title(); ?>
                            </h3>

                            <?php if ( get_the_content() ) : ?>
                                <div class="cw-card__text cw-ideal__text">
                                    <?php echo wp_kses_post( get_the_content() ); ?>
                                </div>
                            <?php endif; ?>
                        </article>

                    <?php endwhile; wp_reset_postdata(); ?>
                </div>
            <?php endif; ?>

        </div>
    </section>

		<?php
    $faq_title        = get_field( 'faq_title' );
    $faq_button_label = get_field( 'faq_button_label' );
    $faq_button_url   = get_field( 'faq_button_url' );

    $faq_query = new WP_Query( [
        'post_type'      => 'cw_card',
        'posts_per_page' => -1,
        'tax_query'      => [
            [
                'taxonomy' => 'cw_card_group',
                'field'    => 'slug',
                'terms'    => 'faq',
            ],
        ],
        'orderby' => 'menu_order',
        'order'   => 'ASC',
    ] );
    ?>

    <section class="cw-section cw-faq">
        <div class="cw-container">

            <?php if ( $faq_title ) : ?>
                <header class="cw-section__header cw-faq__header">
                    <h2 class="cw-h2 cw-faq__title">
                        <?php echo wp_kses_post( $faq_title ); ?>
                    </h2>
                </header>
            <?php endif; ?>

            <?php if ( $faq_query->have_posts() ) : ?>
                <div class="cw-faq__grid">
                    <?php while ( $faq_query->have_posts() ) : $faq_query->the_post(); ?>
                        <article class="cw-faq__item">
                            <h3 class="cw-faq__question">
                                <?php the_title(); ?>
                            </h3>

                            <?php if ( get_the_content() ) : ?>
                                <div class="cw-faq__answer">
                                    <?php echo wp_kses_post( get_the_content() ); ?>
                                </div>
                            <?php endif; ?>
                        </article>
                    <?php endwhile; wp_reset_postdata(); ?>
                </div>
            <?php endif; ?>

            <?php if ( $faq_button_label ) : ?>
                <div class="cw-faq__cta">
                    <?php if ( $faq_button_url ) : ?>
                        <a href="<?php echo esc_url( $faq_button_url ); ?>"
                           class="cw-button cw-button--primary">
                            <?php echo esc_html( $faq_button_label ); ?>
                        </a>
                    <?php else : ?>
                        <button class="cw-button cw-button--primary">
                            <?php echo esc_html( $faq_button_label ); ?>
                        </button>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

        </div>
    </section>

		<?php
    $testimonials_title        = get_field( 'testimonials_title' );
    $testimonials_button_label = get_field( 'testimonials_button_label' );
    $testimonials_button_url   = get_field( 'testimonials_button_url' );

    $testimonials = new WP_Query( [
        'post_type'      => 'cw_card',
        'posts_per_page' => -1,
        'tax_query'      => [
            [
                'taxonomy' => 'cw_card_group',
                'field'    => 'slug',
                'terms'    => 'testimonials',
            ],
        ],
        'orderby' => 'menu_order',
        'order'   => 'ASC',
    ] );
    ?>

    <?php if ( $testimonials->have_posts() ) : ?>
    <section class="cw-section cw-testimonials">
        <div class="cw-container">

            <?php if ( $testimonials_title ) : ?>
                <h2 class="cw-testimonials__title">
                    <?php echo wp_kses_post( $testimonials_title ); ?>
                </h2>
            <?php endif; ?>

            <div class="cw-testimonials__slider">
                <?php while ( $testimonials->have_posts() ) : $testimonials->the_post(); ?>
                    <?php $role = get_field( 'card_role' ); ?>
                    <div class="cw-testimonials__slide">
                        <div class="cw-testimonials__quote">
                            <?php echo wp_kses_post( get_the_content() ); ?>
                        </div>
                        <p class="cw-testimonials__author">
                            <strong><?php the_title(); ?></strong>
                            <?php if ( $role ) : ?>
                                <span>, <?php echo esc_html( $role ); ?></span>
                            <?php endif; ?>
                        </p>
                    </div>
                <?php endwhile; wp_reset_postdata(); ?>
            </div>

            <?php if ( $testimonials_button_label ) : ?>
                <div class="cw-testimonials__cta">
                    <a href="<?php echo esc_url( $testimonials_button_url ?: '#' ); ?>"
                       class="cw-button cw-button--primary">
                        <?php echo esc_html( $testimonials_button_label ); ?>
                    </a>
                </div>
            <?php endif; ?>

        </div>
    </section>
    <?php endif; ?>

		<?php
		$green_title  = get_field('green_cta_title');
		$green_text   = get_field('green_cta_text');
		$green_btn    = get_field('green_cta_button_label');
		$green_url    = get_field('green_cta_button_url');
		$green_left   = get_field('green_cta_left_image');
		$green_right  = get_field('green_cta_right_image');
    ?>

    <section class="cw-section cw-cta" id="help">
        <div class="cw-container">

            <div class="cw-cta__box">

                <?php if ($green_left): ?>
                    <img class="cw-cta__deco cw-cta__deco--left"
                         src="<?php echo esc_url($green_left['url']); ?>"
                         alt="">
                <?php endif; ?>

                <?php if ($green_right): ?>
                    <img class="cw-cta__deco cw-cta__deco--right"
                         src="<?php echo esc_url($green_right['url']); ?>"
                         alt="">
                <?php endif; ?>

                <div class="cw-cta__content">

                    <?php if ($green_title): ?>
                        <h2 class="cw-cta__title">
                            <?php echo wp_kses_post($green_title); ?>
                        </h2>
                    <?php endif; ?>

                    <?php if ($green_text): ?>
                        <p class="cw-cta__text">
                            <?php echo wp_kses_post($green_text); ?>
                        </p>
                    <?php endif; ?>

                    <?php if ($green_btn): ?>
                        <a href="<?php echo esc_url($green_url ?: '#'); ?>"
                           class="cw-button cw-button--primary">
                            <?php echo esc_html($green_btn); ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </section>
</main>

<?php
get_footer();
