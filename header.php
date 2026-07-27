<?php

/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package SBX_Starter_Theme
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@100;300;400;500;600;700;800;900&display=swap" rel="stylesheet">    
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
    <div id="page" class="site" data-scroll-container>

        <?php get_template_part('template-parts/section', 'notice'); ?>

        <header id="masthead" class="site-header g-padx" data-scroll-section>

            <!-- Header content here -->
            <nav class="navbar navbar-expand-md navbar-dark" role="navigation">
                <div class="hdr">
                    <!-- Header logo -->
                    <div class="brand">
                        <a href="<?php echo home_url(); ?>">
                            <?php
                                $custom_logo_id = get_theme_mod('custom_logo');
                                $logo = wp_get_attachment_image_src($custom_logo_id); 
                            ?>
                            <img class="brand-image wht" src="<?= esc_url($logo[0]); ?>" alt="<?= get_bloginfo( 'name' ) ?>"/>
                        </a>
                    </div>

                    <nav class="navbar">
                        <?php
                            wp_nav_menu(array(
                                'menu'         => 'navbar-top',
                                'depth'             => 2, // 1 = no dropdowns, 2 = with dropdowns.
                                'container'         => 'div',
                                // 'container_class'   => 'collapse navbar-collapse',
                                'container_id'      => 'navbarNav',
                                'menu_class'        => 'nav navbar-nav',
                                'fallback_cb'       => 'WP_Bootstrap_Navwalker::fallback',
                                'walker'            => new WP_Bootstrap_Navwalker(),
                            ));
                        ?>
                    </nav>

                    <?php
                        $menu_name = 'navbar-top';
                        $menu_items = wp_get_nav_menu_items($menu_name);

                        $total = count($menu_items);
                        $main_items = array_slice($menu_items, 0, $total - 1);
                        $action_items = array_slice($menu_items, -1);
                    ?>

                    <div class="hdr-actions d-none d-lg-block">
                        <?php foreach ($action_items as $item): ?>
                            <button class="btn md bkg-green black">
                                <a href="<?php echo esc_html($item->url); ?>">
                                    <div class="btn-text"><?php echo esc_html($item->title); ?></div>
                                    <span class="hover-bkg"></span>
                                </a>
                            </button>
                            <!-- <li class="menu-item">
                                <a href="<?php echo esc_url($item->url); ?>" class="nav-link">
                                    <?php echo esc_html($item->title); ?>
                                </a>
                            </li> -->
                        <?php endforeach; ?>
                        
                    </div>


                    <div class="hdr-actions menu-icon d-lg-none">
                        <div class="text">Menu</div>
                        <div class="menu-burger">
                            <div class="burger"></div>
                        </div>
                    </div>
                </div>
            </nav>


            <div class="mega-menu pad-x">
                <div class="menu-wrap d-flex justify-content-center">
                    <div class="col-12">
                        <nav>
                            <?php
                                wp_nav_menu(array(
                                    'menu'         => 'navbar-top',
                                    'depth'             => 2,
                                    'container'         => 'div',
                                    'container_id'      => 'mega-navbarNav',
                                    'menu_class'        => 'mega-nav',
                                    'fallback_cb'       => 'WP_Bootstrap_Navwalker::fallback',
                                    'walker'            => new WP_Bootstrap_Navwalker(),
                                ));
                            ?>
                        </nav>
                    </div>

                </div>
                
            </div>
            

        </header>