<?php get_header() ?>

<!-- Hero section -->
<section class="hero">
    <div class="hero-bkg"></div>
    <div class="hero-main g-padx">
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
        <div class="hero-media mt-4 js-anime fadeInBottom">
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

<!-- Features section -->
<section class="g-padx pt-1 pb-lg-0 pb-0">
    <div class="row d-flex justify-content-center">
        <div class="col-lg-10 text-center">
            <div class="sec-hdr chip pink js-anime fadeInTop"><?= get_field('features_section_heading'); ?></div>
            <div class="sec-hdr lg mt-1 js-anime fadeInTop"><?= get_field('features_section_caption'); ?></div>
            <div class="sec-text mt-1 js-anime fadeInTop"><?= get_field('features_section_lead_text'); ?></div>
        </div>
    </div>

    <div class="row d-flex justify-content-center mt-3">
        <div class="col-lg-12">
            <?php if (have_rows('silo_modules')) : ?>
                <div class="sticky-cards-wrap">
                    <?php while (have_rows('silo_modules')) : the_row(); ?>
                        <div class="sticky-card <?= get_sub_field('module_theme'); ?>">
                            <div class="row d-flex justify-content-between align-items-center">
                                <div class="col-lg-7">
                                    <div class="sec-hdr mmd"><?= get_sub_field('module_name'); ?></div>
                                    <div class="sec-text has-icon <?= get_sub_field('module_theme'); ?>"><?= get_sub_field('module_features'); ?></div>
                                </div>
                                <div class="col-lg-5 d-flex justify-content-end">
                                    <?php if (get_sub_field('info_graphics_video')) : ?>
                                        <video class="benefit-video" autoplay muted loop>
                                            <source src="<?= get_sub_field('info_graphics_video')['url']; ?>" type="video/mp4">
                                        </video>
                                        <?php else : ?>
                                        <img class="benefit-img" src="<?= get_sub_field('module_illustration')['url']; ?>" alt="">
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
<section class="features-overview g-padx pb-lg-5 pb-4">
    <div class="row d-flex flex-column align-items-center justify-content-center">
        <!-- <div class="col-lg-10 text-center">
            <div class="sec-hdr chip primary js-anime fadeInTop"><?= get_field('features_overview_section_heading'); ?></div>
            <div class="sec-hdr lg mt-1 js-anime fadeInTop"><?= get_field('features_overview_section_caption'); ?></div>
        </div> -->
        <div class="col-lg-12 d-flex mt-lg-3 mt-0">
            <?php if (get_field('features_overview_section_video')) : ?>
                <video class="w-100 h-auto" autoplay muted playsinline loop>
                    <source src="<?= get_field('features_overview_section_video')['url']; ?>" type="video/mp4">
                </video>
                <?php else : ?>
                <img class="w-100 h-auto js-anime fadeInBottom" src="<?= get_field('features_overview_section_image')['url']; ?>" alt="">
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- SILO Usage section -->
<section class="g-padx pt-1 pb-lg-5 pb-3">
    <div class="row d-flex justify-content-center">
        <div class="col-lg-10 text-center">
            <div class="sec-hdr chip primary js-anime fadeInTop"><?= get_field('usage_section_heading'); ?></div>
            <div class="sec-hdr lg mt-1 js-anime fadeInTop"><?= get_field('usage_section_caption'); ?></div>
            <div class="sec-text mt-1 js-anime fadeInTop"><?= get_field('usage_section_lead_text'); ?></div>
        </div>
    </div>

    <div class="row d-flex justify-content-center mt-lg-3 mt-2">
        <div class="col-lg-12">
            <?php if (have_rows('silo_usage')) : ?>
                <div class="grid-cards-wrap">
                    <?php while (have_rows('silo_usage')) : the_row(); ?>
                        <div class="grid-card <?= get_sub_field('usage_theme'); ?> js-anime fadeInTop">
                            <div class="icon">
                                <img src="<?= get_sub_field('icon')['url']; ?>" alt="">
                            </div>
                            <div class="sec-hdr sm mt-1"><?= get_sub_field('usage_title'); ?></div>
                            <div class="sec-text sm mt-1"><?= get_sub_field('usage_preamble'); ?></div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?> 
        </div>
    </div>
</section>

<!-- Mobile App Section -->
<section class="mobile-app-overview bkg-blue-gradient g-padx pb-5 pt-lg-0 pt-3">
    <div class="row d-flex align-items-center justify-content-between">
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
            <?php if (get_field('features_overview_section_video')) : ?>
                <img class="w-100 h-auto js-anime fadeInBottom" src="<?= get_field('mobile_app_section_image', 'option')['url']; ?>" alt="">
            <?php endif; ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>