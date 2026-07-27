<?php get_header() ?>

<!-- Hero section -->
<section class="hero">
    <div class="hero-main g-padx">
        <div class="caption-wrap">
            <div class="sec-hdr xl text-capitalize text-center js-anime fadeInTop">News & Insights</div>
            <!-- <div class="sec-text text-center mt-1 js-anime fadeInTop"><?= get_field('hero_lead_text'); ?></div> -->
        </div>
    </div>
</section>


<section class="g-padx pb-lg-5 pb-3">

    <form class="filter-form" action="<?php echo site_url() ?>/wp-admin/admin-ajax.php" method="POST" id="filter-2">
        <ul class="filter-group">

            <?php if ($terms = get_terms(array('taxonomy' => 'news-categories', 'orderby' => 'name'))) : ?>

                <li class="filter-item">
                    <input name="categoryfilter" type="radio" value="all" id="filter-all" class="filter-radio" checked>
                    <label for="filter-all">
                        All Categories
                    </label>
                </li>

                <?php foreach ($terms as $term) : ?>
                    <li class="filter-item">
                        <input name="categoryfilter" type="radio" value="<?= $term->term_id ?>" id="filter-<?= $term->term_id ?>" class="filter-radio">
                        <label for="filter-<?= $term->term_id ?>">
                            <?= $term->name ?>
                        </label>
                    </li>
                <?php endforeach; ?>

            <?php endif; ?>

        </ul>
        <button type="submit" class="d-none" id="submitajax">Submit</button>
        <input type="hidden" name="action" value="resources">
    </form>

    <!-- Resources loop + Inject AJAX response -->
    <?php if (have_posts()) : ?>

        <div class="news-wrap md" id="response">

            <?php while (have_posts()) : the_post(); ?>

                <?php get_template_part('template-parts', news_cards()) ?>

            <?php endwhile; ?>


        </div>

    <?php else : ?>

        <div class="sec-hdr lg clr text-center">There are currently no resources to show.</div>

    <?php endif;
    wp_reset_postdata(); ?>
    <!-- end Resources loop -->

    <!-- Custom Bootstrap pagination  -->
    <?= bootstrap_pagination(); ?>


</section>


<?php get_footer() ?>