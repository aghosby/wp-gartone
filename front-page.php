<?php get_header() ?>

<!-- Hero section -->
<section class="hero">
    <div class="hero-bkg"></div>
    <div class="hero-main g-padx">
        <div class="caption-wrap">
            <div class="sec-hdr xl text-capitalize text-center js-anime fadeInTop"><?= get_field('hero_caption'); ?></div>
            <div class="sec-text black text-center mt-1 js-anime fadeInTop"><?= get_field('hero_lead_text'); ?></div>
            <div class="btn-hld mt-2 js-anime fadeInTop">
                <button class="btn lg primary">
                    <a href="<?= get_field('hero_cta')['url']; ?>">
                        <div class="btn-text"><?= get_field('hero_cta')['title']; ?></div>
                        <span class="hover-bkg"></span>
                    </a>
                </button>
            </div>
        </div>
        
        <div class="hero-rating w-100 my-4 overflow-hidden">
            <div class="row d-flex justify-content-between align-items-center">
                <div class="col-lg-4 col-12 d-flex flex-lg-row flex-column gap-1 justify-content-lg-start justify-content-center align-items-center js-anime fadeInRight">
                    <img class="review-sec-img" src="<?= get_field('review_section_image')['url']; ?>" alt="" />
                    <div class="sec-text mmd"><?= get_field('review_section_caption'); ?></div>
                </div>
                <div class="col-lg-4 col-12 d-flex align-items-center justify-content-lg-end justify-content-center mt-lg-0 mt-2 gap-1 js-anime fadeInLeft">
                    <div class="sec-hdr md"><?= get_field('review_section_rating'); ?></div>
                    <div class="sec-text d-flex flex-column">
                        <div class="star-wrap d-flex">
                            <img src="<?= get_field('review_section_icon')['url']; ?>" alt="" />
                            <img src="<?= get_field('review_section_icon')['url']; ?>" alt="" />
                            <img src="<?= get_field('review_section_icon')['url']; ?>" alt="" />
                            <img src="<?= get_field('review_section_icon')['url']; ?>" alt="" />
                            <img src="<?= get_field('review_section_icon')['url']; ?>" alt="" />
                        </div>
                        <p class="mmd"><?= get_field('review_section_lead_text'); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="hero-media js-anime fadeInBottom">
            <?php if (get_field('featured_full_video')) : ?>
                <video class="hero__video" autoplay muted playsinline loop>
                    <source src="<?= get_field('featured_full_video')['url']; ?>" type="video/mp4">
                </video>
                <?php else : ?>
                <img class="hero__img only-desktop" src="<?= get_the_post_thumbnail_url(); ?>" alt="">
            <?php endif; ?>
        </div>

        <div class="hero-rings">
            <div class="ring-1 hero-float">
                <?php if (get_field('hero_ring_1')) : ?>
                    <img src="<?= get_field('hero_ring_1')['url']; ?>" alt="">
                <?php endif; ?>
            </div>
            <div class="ring-2 hero-float hero-float-delay">
                <?php if (get_field('hero_ring_2')) : ?>
                    <img src="<?= get_field('hero_ring_2')['url']; ?>" alt="">
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Partners section -->
<section class="g-padx pt-lg-0 pt-3 pb-5">
    <div class="partner-container">
        <?php if (have_rows('partners')) : ?>
            <div class="partner-wrap">
                <!-- Start posts loop -->
                <?php while (have_rows('partners')) : the_row(); ?>
                    <div class="partner-hld">
                        <a href="<?= get_sub_field('link')['url']; ?>" class="">
                            <img class="<?= get_sub_field('image_size'); ?>" src="<?= get_sub_field('logo')['url']; ?>" alt="" />
                        </a>
                    </div>
                <?php endwhile; ?>
                <?php while (have_rows('partners')) : the_row(); ?>
                    <div class="partner-hld">
                        <a href="<?= get_sub_field('link')['url']; ?>" class="">
                            <img class="<?= get_sub_field('image_size'); ?>" src="<?= get_sub_field('logo')['url']; ?>" alt="" />
                        </a>
                    </div>
                <?php endwhile; ?>
                <!-- End posts loop -->
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Metrics section -->
<section class="g-padx mt-lg-3 mt-1 mb-5">
    <div class="row d-flex justify-content-center">
        <div class="col-lg-10 col-12 text-center">
            <div class="sec-hdr chip primary js-anime fadeInTop"><?= get_field('metrics_heading'); ?></div>
        </div>
    </div>

    <div class="row mt-lg-2 mt-1">
       <?php if (have_rows('silo_metrics')) : ?>
            <div class="metrics-wrap d-flex flex-lg-row flex-column justify-content-lg-between justify-content-center">
                <?php while (have_rows('silo_metrics')) : the_row(); ?>
                    <div class="metric-card text-center col-lg-3 js-anime fadeInBottom">
                        <div class="count mt-1">
                            <span><?= get_sub_field('metric_prefix'); ?></span><span class="counter" data-target="<?= get_sub_field('metric_count'); ?>">0</span><span><?= get_sub_field('metric_suffix'); ?></span>
                        </div>
                        <div class="sec-hdr mmd"><?= get_sub_field('metric_title'); ?></div>
                        <div class="sec-text md mt-1"><?= get_sub_field('metric_preamble'); ?></div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php endif; ?> 
    </div>
</section>

<!-- Benefits section -->
<section class="g-padx pt-1 pb-lg-5 pb-3">
    <div class="row d-flex justify-content-center">
        <div class="col-lg-10 text-center">
            <div class="sec-hdr chip pink js-anime fadeInTop"><?= get_field('benefits_section_heading'); ?></div>
            <div class="sec-hdr lg mt-1 js-anime fadeInTop"><?= get_field('benefits_section_caption'); ?></div>
            <div class="sec-text mt-1 js-anime fadeInTop"><?= get_field('benefits_section_lead_text'); ?></div>
        </div>
    </div>

    <div class="row d-flex justify-content-center mt-3">
        <div class="col-lg-12">
            <?php if (have_rows('silo_benefits')) : ?>
                <div class="sticky-cards-wrap">
                    <?php while (have_rows('silo_benefits')) : the_row(); ?>
                        <div class="sticky-card <?= get_sub_field('theme'); ?>">
                            <div class="row d-flex justify-content-between align-items-center">
                                <div class="col-lg-7">
                                    <div class="icon">
                                        <img src="<?= get_sub_field('icon')['url']; ?>" alt="">
                                    </div>
                                    <div class="sec-hdr mmd mt-lg-2 mt-1"><?= get_sub_field('benefit_title'); ?></div>
                                    <div class="sec-text text-black mt-1"><?= get_sub_field('benefit_preamble'); ?></div>
                                    <button class="btn <?= get_sub_field('cta_width'); ?> bkg-wht <?= get_sub_field('theme'); ?> mt-1">
                                        <a href="<?= get_sub_field('benefit_cta')['url']; ?>">
                                            <div class="btn-text"><?= get_sub_field('benefit_cta')['title']; ?></div>
                                            <span class="hover-bkg"></span>
                                        </a>
                                    </button>
                                </div>
                                <div class="col-lg-5 d-flex justify-content-end">
                                    <?php if (get_sub_field('info_graphics_video')) : ?>
                                        <video class="benefit-video" autoplay muted playsinline loop>
                                            <source src="<?= get_sub_field('info_graphics_video')['url']; ?>" type="video/mp4">
                                        </video>
                                        <?php else : ?>
                                        <img class="benefit-img mt-lg-0 mt-3" src="<?= get_sub_field('info_graphics_image')['url']; ?>" alt="">
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?> 
        </div>
    </div>
</section>

<!-- Features Overview Section -->
<section class="g-padx pb-lg-5 pb-3">
    <div class="row d-flex flex-column align-items-center justify-content-center">
        <div class="col-lg-10 text-center">
            <div class="sec-hdr chip primary js-anime fadeInTop"><?= get_field('features_overview_section_heading'); ?></div>
            <div class="sec-hdr lg mt-1 js-anime fadeInTop"><?= get_field('features_overview_section_caption'); ?></div>
        </div>
    </div>

    <div class="w-100 d-flex mt-3">
        <?php if (get_field('features_overview_section_video')) : ?>
            <div class="row features-overview d-flex flex-lg-row flex-column-reverse justify-content-between align-items-center">
                <div class="col-lg-5 features-sec-info d-lg-block d-none mt-lg-0 mt-2">
                    <div class="sec-hdr text-white md text-lg-start text-center mt-1 js-anime fadeInTop"><?= get_field('features_overview_section_mid_caption'); ?></div>
                    <div class="sec-text text-white text-lg-start text-center mt-1 js-anime fadeInTop"><?= get_field('features_overview_section_mid_preamble'); ?></div>
                    <div class="btn-hld d-flex justify-content-lg-start justify-content-center mt-2 js-anime fadeInTop">
                        <button class="btn lg bkg-wht primary">
                            <a href="<?= get_field('features_overview_section_mid_cta')['url']; ?>">
                                <div class="btn-text"><?= get_field('features_overview_section_mid_cta')['title']; ?></div>
                                <span class="hover-bkg"></span>
                            </a>
                        </button>
                    </div>
                </div>
                <div class="features-video-wrap d-flex justify-content-lg-start justify-content-center">
                    <?php if (get_field('features_overview_section_video')) : ?>
                        <video class="features-video d-lg-block d-none" autoplay muted loop>
                            <source src="<?= get_field('features_overview_section_video')['url']; ?>" type="video/mp4">
                        </video>
                        <video class="features-video d-lg-none d-block" autoplay muted playsinline loop>
                            <source src="<?= get_field('features_overview_section_mobile_video')['url']; ?>" type="video/mp4">
                        </video>
                        <?php else : ?>
                        <img class="w-100 h-auto mt-lg-0 mt-3" src="<?= get_field('features_overview_section_image')['url']; ?>" alt="">
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- SILO Overview section -->
<section class="silo-overview py-lg-3 py-3">
    <!-- <div class="sec-bkg blue"></div> -->
    <div class="sec-main g-padx d-flex flex-column justify-content-center align-items-center">
        <div class="col-lg-10 d-flex flex-column justify-content-center align-items-center text-center">
            <div class="sec-hdr chip primary js-anime fadeInTop"><?= get_field('silo_overview_section_heading'); ?></div>
            <div class="sec-hdr lg text-capitalize text-center mt-1 js-anime fadeInTop"><?= get_field('silo_overview_section_caption'); ?></div>
            <div class="sec-text text-center mt-1 js-anime fadeInTop"><?= get_field('silo_overview_section_lead_text'); ?></div>
            <div class="btn-hld mt-2 js-anime fadeInTop">
                <button class="btn lg auto primary">
                    <a href="<?= get_field('silo_overview_section_cta')['url']; ?>">
                        <div class="btn-text"><?= get_field('silo_overview_section_cta')['title']; ?></div>
                        <span class="hover-bkg"></span>
                    </a>
                </button>
            </div>
        </div>
        <div class="sec-media w-100 text-center mt-4">
            <?php if (get_field('silo_overview_section_video')) : ?>
                <video class="js-anime fadeInBottom" autoplay muted playsinline loop>
                    <source src="<?= get_field('silo_overview_section_video')['url']; ?>" type="video/mp4">
                </video>
                <?php else : ?>
                <img class="w-80 h-auto js-anime fadeInBottom" src="<?= get_field('silo_overview_section_image')['url']; ?>" alt="">
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="testimonials py-lg-4 py-3" id="testimonials">
    <div class="g-padx d-flex flex-column justify-content-center align-items-center">
        <div class="sec-hdr chip primary js-anime fadeInTop"><?= get_field('testimonials_section_heading'); ?></div>
        <div class="sec-hdr lg text-capitalize text-center mt-1 js-anime fadeInTop"><?= get_field('testimonials_section_caption'); ?></div>
        <?php if (have_rows('testimonials')) : ?>
            <div class="testimonials__carousel">
                <?php while (have_rows('testimonials')) : the_row(); ?>
                    <div class="testimonials__hld js-anime fadeInBottom">
                        <div class="info">
                            <div class="outer">
                                <div class="photo" style="background-image: url('<?= get_sub_field('photo')['sizes']['large']; ?>');"></div>
                            </div>
                            <div class="details">
                                <div class="title"><?= get_sub_field('name'); ?></div>
                                <div class="role"><?= get_sub_field('role'); ?></div>
                            </div>
                        </div>
                        <div class="content mt-1">
                            <div class="sec-text"><?= get_sub_field('content'); ?></div>
                        </div>
                    </div>
                <?php endwhile; ?>
                <!-- <div class="testimonials__hld js-anime fadeInBottom">
                </div> -->
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Mobile App Section -->
<section class="mobile-app-overview bkg-blue-gradient g-padx pb-5 pt-lg-0 pt-3">
    <div class="row d-flex align-items-center justify-content-lg-between justify-content-center">
        <div class="col-lg-6 d-flex flex-column justify-content-lg-start justify-content-center align-items-lg-start align-items-center">
            <div class="sec-hdr chip secondary js-anime fadeInRight"><?= get_field('mobile_app_section_heading', 'option'); ?></div>
            <div class="sec-hdr lg text-lg-start text-center mt-1 js-anime fadeInRight"><?= get_field('mobile_app_section_caption', 'option'); ?></div>
            <div class="sec-text text-lg-start text-center mt-1 js-anime fadeInRight"><?= get_field('mobile_app_section_preamble', 'option'); ?></div>
            <div class="btn-hld mt-2 d-flex gap-1">
                <button class="btn lg primary js-anime fadeInRight">
                    <a href="<?= get_field('mobile_app_section_ios_cta', 'option'); ?>">
                        <div class="btn-text">
                            <img class="" src="<?= get_field('mobile_app_ios_image_light', 'option')['url']; ?>" alt="">
                        </div>
                        <span class="hover-bkg"></span>
                    </a>
                </button>
                <button class="btn lg primary js-anime fadeInRight">
                    <a href="<?= get_field('mobile_app_section_android_cta', 'option'); ?>">
                        <div class="btn-text">
                            <img class="" src="<?= get_field('mobile_app_android_image_light', 'option')['url']; ?>" alt="">
                        </div>
                        <span class="hover-bkg"></span>
                    </a>
                </button>
            </div>
        </div>

        <div class="col-lg-5 d-flex mt-3">
            <img class="w-100 h-auto js-anime fadeInLeft" src="<?= get_field('mobile_app_section_image', 'option')['url']; ?>" alt="">
        </div>
    </div>
</section>

<!-- News Section -->
<section class="g-padx mt-lg-3 mt-0 pb-lg-5 pb-4">
    <div class="row justify-content-between align-items-center">
        <div class="col-lg-8 d-flex flex-column justify-content-lg-start justify-content-center align-items-lg-start align-items-center">
            <div class="sec-hdr chip primary mb-lg-1 mb-1 js-anime fadeInRight"><?= get_field('news_section_heading'); ?></div>
            <div class="sec-hdr text-lg-start text-center lg mb-lg-1 js-anime fadeInRight"><?= get_field('news_section_caption'); ?></div>
        </div>
        <div class="col-lg-3 d-flex justify-content-lg-end justify-content-center">
            <div class="btn-hld mt-lg-2 mt-2">
                <button class="btn lg auto primary js-anime fadeInLeft">
                    <a href="<?= get_field('news_section_link')['url']; ?>">
                        <div class="btn-text"><?= get_field('news_section_link')['title']; ?></div>
                        <span class="hover-bkg"></span>
                    </a>
                </button>
            </div>
        </div>
    </div>

    <div class="news-wrap md justify-content-between align-items-start mt-lg-2 mt-2">

        <?php
            // Create query
            $query_args = array(
                'post_type' => 'news',
                'posts_per_page' => 3,
                //'meta_key' => 'featured_news',
                //'orderby' => array('featured_news' => 'DESC'),
            );

            $query = new WP_Query($query_args); 
        ?>
            
        <!-- Start posts loop -->
            <?php if ($query->have_posts()) : ?>
                <?php while ($query->have_posts()) : $query->the_post();?>
                    <!-- Load Featured News template -->
                    <?php get_template_part('template-parts', news_cards()) ?>
                <?php endwhile; wp_reset_query(); ?>
            <?php endif; ?>
        <!-- End posts loop -->
       
    </div>
</section>

<!-- Stripe Section -->
<section class="g-padx pb-5">
    <div class="stripe-section secondary px-lg-5 px-1 d-flex flex-lg-row flex-column justify-content-lg-between justify-content-center align-items-center">
        <div class="col-lg-8 col-12">
            <div class="sec-hdr lg text-lg-start text-center js-anime fadeInRight"><?= get_field('stripe_section_caption'); ?></div>
        </div>
        <div class="col-lg-3 d-flex justify-content-lg-end">
            <div class="btn-hld mt-lg-0 mt-1">
                <button class="btn lg primary js-anime fadeInLeft">
                    <a href="<?= get_field('stripe_section_link')['url']; ?>">
                        <div class="btn-text"><?= get_field('stripe_section_link')['title']; ?></div>
                        <span class="hover-bkg"></span>
                    </a>
                </button>
            </div>
        </div>

        <div class="stripe-patterns">
            <div class="pattern"></div>
            <div class="pattern"></div>
            <div class="pattern"></div>
            <div class="pattern"></div>
        </div>
    </div>
</section>


<?php get_footer() ?>