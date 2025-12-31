<?php
get_header();
?>

<main>
    <h2>Crypto Wallet — стартова тема</h2>

    <?php if ( have_posts() ) : ?>
        <?php while ( have_posts() ) : the_post(); ?>
            <article>
                <h3><?php the_title(); ?></h3>
                <?php the_content(); ?>
            </article>
        <?php endwhile; ?>
    <?php else : ?>
        <p>Поки нічого немає.</p>
    <?php endif; ?>
</main>

<?php
get_footer();
