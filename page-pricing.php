<?php get_header() ?>


<!-- Hero section -->
<section class="hero">
    <div class="hero-main g-padx pb-1">
        <div class="caption-wrap">
            <div class="sec-hdr xl text-capitalize text-center js-anime fadeInTop"><?= get_field('hero_caption'); ?></div>
            <div class="sec-text text-center mt-1 js-anime fadeInTop"><?= get_field('hero_lead_text'); ?></div>
        </div>
    </div>
</section>

<section class="pricing-controls g-padx d-flex justify-content-between align-items-center pt-3">

    <!-- Billing Toggle -->
    <div class="billing-toggle">
        <span class="active" data-cycle="monthly">Monthly</span>
        <span data-cycle="yearly">Yearly</span>
    </div>

    <!-- Custom Dropdown -->
    <div class="custom-dropdown">
        <label>Select Region</label>
        <div class="dropdown-selected">Nigeria</div>
        <div class="dropdown-options">
            <div data-region="nigeria">🇳🇬 Nigeria</div>
            <div data-region="canada">🇨🇦 Canada</div>
            <div data-region="uk">🇬🇧 United Kingdom</div>
            <div data-region="us">🇺🇸 United States</div>
            <div data-region="other">🌍 Other</div>
        </div>
    </div>

</section>

<!-- Pricing Plans section -->
<section class="g-padx pt-1 pb-5">
    <div class="row d-flex justify-content-center">
        <div class="col-lg-12">
            <?php if (have_rows('pricing_plans')) : ?>
                <?php $plan_index = 0; ?>
                <div class="pricing-cards-wrap">
                    <?php while (have_rows('pricing_plans')) : the_row(); ?>
                        <?php $plan_index++; ?>
                        <div class="grid-card <?= get_sub_field('plan_theme'); ?> js-anime fadeInBottom">
                            <div class="sec-hdr mmd"><?= get_sub_field('plan_name'); ?></div>
                            <!-- Only show cost if NOT the 3rd plan -->
                            <?php if ($plan_index !== 3): ?>
                                <div class="cost mt-1 js-price"
                                    <?php if (have_rows('plan_prices')): ?>
                                        <?php while (have_rows('plan_prices')): the_row(); 
                                            $region = get_sub_field('region'); ?>
                                            data-<?= esc_attr($region); ?>-monthly="<?= esc_attr(get_sub_field('monthly_price')); ?>"
                                            data-<?= esc_attr($region); ?>-yearly="<?= esc_attr(get_sub_field('yearly_price')); ?>"
                                        <?php endwhile; ?>
                                    <?php endif; ?>
                                >
                                    <!-- Fallback -->
                                    <span><?= number_format(get_sub_field('plan_cost')); ?></span>/month
                                </div>
                            <?php endif; ?>
                            <div class="preamble mt-1"><?= get_sub_field('plan_preamble'); ?></div>
                            <div class="sec-text has-icon full sm mt-1"><?= get_sub_field('pricing_plan_features'); ?></div>
                            <div class="img-wrap">
                                <img src="<?= get_sub_field('plan_illustration')['url']; ?>" alt="">
                            </div>
                            <button class="btn lg primary">
                                <a href="<?= get_sub_field('plan_cta')['url']; ?>">
                                    <div class="btn-text"><?= get_sub_field('plan_cta')['title']; ?></div>
                                    <span class="hover-bkg"></span>
                                </a>
                            </button>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?> 
        </div>
    </div>
</section>

<!-- Stripe Section -->
<section class="g-padx pb-5 bkg-blue-bottom-gradient">
    <div class="stripe-section lg secondary px-lg-5 px-2 d-flex justify-content-center">
        <div class="col-lg-10 col-12 d-flex gap-2 flex-column align-items-lg-center justify-content-lg-center justify-content-center">
            <div class="sec-hdr lg text-center js-anime fadeInRight"><?= get_field('stripe_section_caption'); ?></div>
            <div class="btn-hld text-center mt-lg-0">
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

<?php get_footer(); ?>