<?php get_header() ?>

<!-- Hero section -->
<section class="hero">
    <div class="hero-bkg"></div>
    <div class="hero-main sec-main g-padx">
        <div class="caption-wrap">
            <div class="sec-hdr xl text-capitalize text-center js-anime fadeInTop"><?= get_field('hero_caption'); ?></div>
            <div class="sec-text text-center mt-1 js-anime fadeInTop"><?= get_field('hero_lead_text'); ?></div>
            <div class="btn-hld mt-2 js-anime fadeInTop">
                <button class="btn lg primary">
                    <a href="<?= get_field('hero_cta')['url']; ?>">
                        <div class="btn-text"><?= get_field('hero_cta')['title']; ?></div>
                        <span class="hover-bkg"></span>
                    </a>
                </button>
            </div>
        </div>
        <div class="sec-media text-center mt-4 js-anime fadeInBottom">
            <img class="w-80 h-auto" src="<?= get_the_post_thumbnail_url(); ?>" alt="">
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

<!-- About SILO section -->
<section class="g-padx pt-1 pb-lg-5 pb-3">
    <div class="row d-flex justify-content-center">
        <div class="col-lg-10 text-center">
            <div class="sec-hdr chip primary js-anime fadeInTop"><?= get_field('about_section_heading'); ?></div>
            <div class="sec-hdr lg mt-1 js-anime fadeInTop"><?= get_field('about_section_caption'); ?></div>
            <div class="sec-text mt-1 js-anime fadeInTop"><?= get_field('about_section_lead_text'); ?></div>
        </div>
    </div>

    <div class="row d-flex justify-content-center mt-1">
        <div class="col-lg-12">
            <?php if (have_rows('silo_details')) : ?>
                <div class="sticky-cards-wrap">
                    <?php while (have_rows('silo_details')) : the_row(); ?>
                        <div class="sticky-card <?= get_sub_field('theme'); ?>">
                            <div class="row d-flex justify-content-between align-items-center">
                                <div class="col-lg-7">
                                    <div class="sec-hdr mmd mt-lg-2 mt-0"><?= get_sub_field('detail_heading'); ?></div>
                                    <div class="sec-text sm has-icon mt-1"><?= get_sub_field('detail_content'); ?></div>
                                </div>
                                <div class="col-lg-5 d-flex justify-content-end mt-lg-0 mt-1">
                                    <img class="benefit-img" src="<?= get_sub_field('illustration')['url']; ?>" alt="">
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?> 
        </div>
    </div>
</section>

<!-- SILO Metrics section -->
<section class="g-padx pb-5">
    <div class="row d-flex justify-content-center">
        <div class="col-lg-10 text-center">
            <div class="sec-hdr chip primary js-anime fadeInTop"><?= get_field('metrics_heading'); ?></div>
            <div class="sec-hdr lg mt-1 js-anime fadeInTop"><?= get_field('metrics_caption'); ?></div>
            <div class="sec-text mt-1 js-anime fadeInTop"><?= get_field('metrics_lead_text'); ?></div>
        </div>
    </div>

    <div class="row d-flex justify-content-center mt-3">
        <div class="col-lg-12">
            <?php if (have_rows('silo_metrics')) : ?>
                <div class="metric-cards-wrap">
                    <?php while (have_rows('silo_metrics')) : the_row(); ?>
                        <div class="grid-card <?= get_sub_field('theme'); ?> js-anime fadeInTop">
                            <div class="sec-hdr md mt-1"><?= get_sub_field('metric_title'); ?></div>
                            <div class="sec-text sm mt-1"><?= get_sub_field('metric_preamble'); ?></div>
                            <div class="img-wrap">
                                <img src="<?= get_sub_field('featured_image')['url']; ?>" alt="">
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?> 
        </div>
    </div>
</section>


<!-- FAQ SECTION -->
<section id="faqs" class="g-padx bkg-blue py-lg-4 py-3">
    <div class="row d-flex justify-content-center">
        
        <div class="col-lg-10 text-center">
            <div class="sec-hdr chip primary js-anime fadeInTop"><?= get_field('faq_section_heading'); ?></div>
            <div class="sec-hdr lg mt-1 js-anime fadeInTop"><?= get_field('faq_section_caption'); ?></div>
        </div>

        <div class="col-lg-10">
            <?php if (have_rows('faqs')) : ?>
                <div class="accordion__wrap">
                    <?php while (have_rows('faqs')) : the_row(); ?>
                        <div class="accordion__hld">
                            <div class="intro">
                                <div class="title"><?= get_sub_field('question'); ?></div>
                                <div class="icon">
                                    <i class="fas fa-chevron-down" aria-hidden="true"></i>
                                </div>
                            </div>
                            <div class="content">
                                <div class="sec-text"><?= get_sub_field('answer'); ?></div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?> 
        </div>
    </div>
</section>

<!-- Mobile App Section -->
<section class="mobile-app-overview bkg-blue-gradient g-padx pb-5 pt-lg-0 pt-3">
    <div class="row d-flex align-items-center justify-content-lg-between justify-content-center">
        <div class="col-lg-6 d-flex flex-column justify-content-lg-start justify-content-center align-items-lg-start align-items-center">
            <div class="sec-hdr chip secondary js-anime fadeInTop"><?= get_field('mobile_app_section_heading', 'option'); ?></div>
            <div class="sec-hdr lg text-lg-start text-center mt-1 js-anime fadeInTop"><?= get_field('mobile_app_section_caption', 'option'); ?></div>
            <div class="sec-text text-lg-start text-center mt-1 js-anime fadeInTop"><?= get_field('mobile_app_section_preamble', 'option'); ?></div>
            <div class="btn-hld mt-2 d-flex gap-1">
                <button class="btn lg primary js-anime fadeInTop">
                    <a href="<?= get_field('mobile_app_section_ios_cta', 'option'); ?>">
                        <div class="btn-text">
                            <img class="" src="<?= get_field('mobile_app_ios_image_light', 'option')['url']; ?>" alt="">
                        </div>
                        <span class="hover-bkg"></span>
                    </a>
                </button>
                <button class="btn lg primary js-anime fadeInTop">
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
            <img class="w-100 h-auto js-anime fadeInBottom" src="<?= get_field('mobile_app_section_image', 'option')['url']; ?>" alt="">
        </div>
    </div>
</section>


<!-- Stripe Section -->
<section class="g-padx pb-5 bkg-blue-bottom-gradient">
    <div class="stripe-section secondary px-lg-5 px-1 d-flex flex-lg-row flex-column justify-content-lg-between justify-content-center align-items-center">
        <div class="col-lg-8 col-12">
            <div class="sec-hdr lg text-lg-start text-center js-anime fadeInRight"><?= get_field('stripe_section_caption'); ?></div>
        </div>
        <div class="col-lg-3 d-flex justify-content-lg-end">
            <div class="btn-hld mt-lg-0 mt-1">
                <button class="btn lg primary js-anime fadeInRight">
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