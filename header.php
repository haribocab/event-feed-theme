<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>" />
    <meta name="viewport" content="width=device-width" />
    <?php wp_head(); ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,100..900;1,100..900&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>
<body <?php body_class('pt-[72px]'); ?>>

<div id="menu-overlay"></div>

<header id="header" class="fixed w-full top-0 shadow z-10">
    <div class="max-w-screen-xl px-4 mx-auto">
        <div class="py-6 flex justify-between">
            <?php if ( is_front_page() || is_home() || is_front_page() && is_home() ) { echo '<h1>'; } ?>
            <a href="<?php echo esc_url( home_url( '/' ) ) ?>" title="<?php echo esc_attr( get_bloginfo( 'name' ) ) ?>"><?php echo esc_html( get_bloginfo( 'name' ) ) ?></a>
            <?php if ( is_front_page() || is_home() || is_front_page() && is_home() ) { echo '</h1>'; } ?>

            <button id="menu-btn" class="w-6 h-6">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 9h16.5m-16.5 6.75h16.5" />
                </svg>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <nav id="menu" class="fixed top-[72px] transition h-[calc(80vh-72px)] w-full md:h-auto shadow opacity-0 hidden">
        <div class="max-w-screen-xl mx-auto">
            <?php if ( has_nav_menu( 'main-menu' ) ) { ?>
                <div class="md:hidden">
                    <div id="mega-menu">
                        <div id="mega-menu-top">
                            <?php wp_nav_menu([
                                'theme_location' => 'main-menu',
                                'container' => false,
                                'depth' => 1,
                                'walker' => new Mega_Menu_Top_Level_Walker(),
                                'menu_class' => 'main-menu'
                            ]); ?>
                        </div>

                        <div id="mega-menu-bottom">
                            <button id="back-btn"><span class="hidden">Back</span></button>
                            <?php  wp_nav_menu([
                                'theme_location' => 'main-menu',
                                'container' => false,
                                'walker' => new Mega_Menu_Bottom_Level_Walker(),
                                'menu_class' => 'main-menu'
                            ]); ?>
                        </div>
                    </div>
                </div>

                <div class="hidden md:block">
                    <div id="regular-menu">
                        <?php wp_nav_menu( array(
                            'theme_location' => 'main-menu',
                            'container'      => false,
                            'menu_class' => 'main-menu'
                        ) );?>
                    </div>
                </div>
            <?php } ?>
        </div>
    </nav><!-- #menu -->
</header><!-- #header -->

<div id="container">

<main id="content" class="min-h-[calc(100vh-72px-56px)]">