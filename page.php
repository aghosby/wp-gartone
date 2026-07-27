<?php

/**
 * The default single page template
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package SBX_Starter_Theme
 */

get_header(); ?>

<main id="primary" class="site-main">

    <!-- Hero section -->
    <section class="hero">
        <div class="hero-main g-padx">
            <div class="caption-wrap">
                <div class="sec-hdr xl js-anime fadeInTop"><?= get_the_title(); ?></div>
                <!-- <div class="sec-text text-center mt-1 js-anime fadeInTop"><?= get_field('hero_lead_text'); ?></div> -->
            </div>
        </div>
    </section>


    <section class="default pb-3 pb-lg-5">
        <div class="container-lg d-lg-block d-none">
            <div class="wysiwyg sec-text sm">
                <?php echo get_the_content(); ?>
            </div>
        </div>

        <div class="d-lg-none g-padx">
            <div class="wysiwyg sec-text sm">
                <?php echo get_the_content(); ?>
            </div>
        </div>


    </section>

</main><!-- #main -->

<?php get_footer(); ?>