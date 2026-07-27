<?php get_header() ?>

<!-- Hero section -->
<section class="hero">
    <div class="hero-main g-padx">
        <div class="caption-wrap">
            <div class="sec-hdr xl text-capitalize text-center js-anime fadeInTop"><?= get_field('title'); ?></div>
            <div class="sec-text text-center mt-1 js-anime fadeInTop"><?= get_field('hero_lead_text'); ?></div>
        </div>
        <div class="hero-media w-100 mt-2">
            <?php if (have_rows('locations')) : ?>
                <div class="grid-cards-wrap">
                    <?php while (have_rows('locations')) : the_row(); ?>
                        <div class="grid-card w-3 <?= get_sub_field('location_theme'); ?> js-anime fadeInBottom">
                            <div class="icon">
                                <img src="<?= get_sub_field('flag')['url']; ?>" alt="">
                            </div>
                            <div class="sec-hdr sm mt-2"><?= get_sub_field('location_name'); ?></div>
                            <div class="sec-text sm mt-1">
                                <div class="footer__contact">
                                    <span class="<?= get_sub_field('location_theme'); ?>"><i class="fas fa-location-dot"></i></span>
                                    <div class="footer__contact-list">
                                        <p class="footer-address black">
                                            <?= get_sub_field('location_address',) ?> 
                                        </p>
                                    </div>
                                </div>

                                <div class="footer__contact phone">
                                    <span class="<?= get_sub_field('location_theme'); ?>"><i class="fas fa-phone"></i></span>
                                    <div class="footer__contact-list">
                                        <a href="tel:<?= get_sub_field('location_phone_no'); ?>" class="d-block black">
                                            <?= get_sub_field('location_phone_no'); ?>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?> 
        </div>
    </div>
</section>

<!-- Contact Details section -->
<section class="bkg-blue g-padx py-lg-5 py-3">
    <div class="row justify-content-between align-items-end">
        <div class="col-lg-6 pe-lg-4 pe-1">
            <div class="sec-hdr md mb-2 js-anime fadeInTop"><?= get_field('contact_form_caption'); ?></div>
            <?= do_shortcode('[wpforms id="1132"]') ?>
            <!-- <div class="map-wrap mt-lg-2 mt-1">
                <iframe class="map js-anime xFlipRight" src="<?= get_field('map_location') ?>" width="600" height="250" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div> -->
        </div>

        <div class="col-lg-6">
            <div class="socials-wrap">
                <div class="socials-img js-anime fadeInBottom">
                    <img src="<?= get_the_post_thumbnail_url(); ?>" alt="">
                </div>
                <div class="socials-content">
                    <div class="sec-hdr mmd js-anime fadeInTop"><?= get_field('contact_form_heading'); ?></div>
                    <div class="sec-text sm mt-lg-1 mt-1 pe-lg-2 pe-1 js-anime fadeInTop"><?= get_field('contact_form_preamble'); ?></div>
                    <div class="socials-btns">
                        <?php if (get_field('facebook', 'option')) : ?>
                            <button class="btn lg bkg-blue black">
                                <a href="<?= get_field('facebook', 'option'); ?>">
                                    <div class="btn-text">Facebook</div>
                                    <span class="hover-bkg"></span>
                                </a>
                            </button>
                        <?php endif; ?>

                        <?php if (get_field('linkedin', 'option')) : ?>
                            <button class="btn lg bkg-purple black">
                                <a href="<?= get_field('linkedin', 'option'); ?>">
                                    <div class="btn-text">LinkedIn</div>
                                    <span class="hover-bkg"></span>
                                </a>
                            </button>
                        <?php endif; ?>

                        <?php if (get_field('youtube', 'option')) : ?>
                            <button class="btn lg bkg-pink black">
                                <a href="<?= get_field('youtube', 'option'); ?>">
                                    <div class="btn-text">Youtube</div>
                                    <span class="hover-bkg"></span>
                                </a>
                            </button>
                        <?php endif; ?>

                        <?php if (get_field('instagram', 'option')) : ?>
                            <button class="btn lg bkg-orange black">
                                <a href="<?= get_field('instagram', 'option'); ?>">
                                    <div class="btn-text">Instagram</div>
                                    <span class="hover-bkg"></span>
                                </a>
                            </button>
                        <?php endif; ?>

                        <?php if (get_field('twitter', 'option')) : ?>
                            <button class="btn lg black js-anime fadeInTop">
                                <a href="<?= get_field('twitter', 'option'); ?>">
                                    <div class="btn-text">Twitter</div>
                                    <span class="hover-bkg"></span>
                                </a>
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>



<!-- Contact Form section -->
<!-- <section id="membership-signup" class="pad-x py-lg-4 py-3">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="sec-hdr primary md text-center"></div>
            <div class="sec-text text-center mt-lg-1"></div>
        </div>
        <div class="col-lg-7">
           
        </div>
    </div> 
</section>
-->



<?php get_footer() ?>