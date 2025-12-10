<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width">
    <link rel="profile" href="http://gmpg.org/xfn/11">
    <link rel="pingback" href="<?php bloginfo('pingback_url'); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <style>
        @font-face {
            font-display: swap;
            font-family: 'Onest';
            font-style: normal;
            font-weight: 400;
            src: url('<?php echo get_stylesheet_directory_uri(); ?>/assets/fonts/onest-v9-latin-regular.woff2') format('woff2');
        }

        @font-face {
            font-display: swap;
            font-family: 'Onest';
            font-style: normal;
            font-weight: 500;
            src: url('<?php echo get_stylesheet_directory_uri(); ?>/assets/fonts/onest-v9-latin-500.woff2') format('woff2');
        }

        @font-face {
            font-display: swap;
            font-family: 'Onest';
            font-style: normal;
            font-weight: 700;
            src: url('<?php echo get_stylesheet_directory_uri(); ?>/assets/fonts/onest-v9-latin-700.woff2') format('woff2');
        }

        @font-face {
            font-display: swap;
            font-family: 'Onest';
            font-style: normal;
            font-weight: 800;
            src: url('<?php echo get_stylesheet_directory_uri(); ?>/assets/fonts/onest-v9-latin-800.woff2') format('woff2');
        }

        @font-face {
            font-display: swap;
            font-family: 'Red Hat Display';
            font-style: normal;
            font-weight: 400;
            src: url('<?php echo get_stylesheet_directory_uri(); ?>/assets/fonts/red-hat-display-v21-latin-regular.woff2') format('woff2');
        }

        @font-face {
            font-family: 'Mongolian Baiti';
            src: local('Mongolian Baiti'), local('MongolianBaiti'),
                url('<?php echo get_stylesheet_directory_uri(); ?>/assets/fonts/MongolianBaiti.woff2') format('woff2');
            font-weight: 400;
            font-style: normal;
            font-display: swap;
        }
    </style>
    <?php wp_head(); ?>
    <!-- Google Tag Manager -->
    <script>
        var gtmHeader = {
            gtmHeadDelay: function () {
                setTimeout(function () {

                    // (function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
                    // new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
                    // j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
                    // 'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
                    // })(window,document,'script','dataLayer','GTM-M424LCP');
                    // 
                }, 3000);
            }
        }
        gtmHeader.gtmHeadDelay.call();
    </script>
    <!-- End Google Tag Manager -->
</head>

<body <?php body_class('bg-white antialiased'); ?>>
    <?php if (is_page_template('templates/page-front.php')):
        $wrapper_class = 'homepage';
    else:
        $wrapper_class = 'internal';
    endif; ?>
    <?php // Fixed Header Options
    $fixed_header = carbon_get_theme_option('fixed_header');
    if ($fixed_header === 'yes'):
        $position = 'fixed ';
        $header_position = 'transform -translate-x-1/2 -translate-y-1/2 logo-menu-wrapper left-1/2 ';
    else:
        $position = 'relative ';
        $header_position = '';
    endif; ?>
    <div id="wrapper" class="flex flex-col overflow-hidden <?= $wrapper_class; ?>">
        <div class="header-top">
            <p class="need-text">Need weekend availability? Just ask — we’ll come to your home or meet you wherever
                works best.</p>
        </div>
        <header id="header" class="<?php echo $position . $header_position ?>z-10 w-full logo-menu-wrapper">
            <div class="container">
                <div
                    class="flex items-center justify-between w-full 3xl:gap-[75px] 2xl:gap-[50px] xl:gap-[40px] lg:gap-[20px]">
                    <div class="logo"><?php the_custom_logo(); ?></div>
                    <div class="top-menu">
                        <nav id="main-nav">
                            <input class="side-menu" type="checkbox" id="side-menu" />
                            <label class="hamb" for="side-menu">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/Hamburger menu.svg"
                                    alt="<?php bloginfo('name'); ?>" class="block w-[100%]">
                            </label>
                            <?php
                            wp_nav_menu(
                                array(
                                    'container_id' => 'primary-menu',
                                    'container_class' => '',
                                    'menu_class' => '',
                                    'theme_location' => '',
                                    'li_class' => 'lg:inline-block relative',
                                    'fallback_cb' => false,
                                )
                            );
                            ?>
                        </nav>
                    </div>
                    <div class="header-btn"><a href="tel:+19162873337" class="cmn-btn hdr-btn"><img
                                src="<?php echo get_template_directory_uri(); ?>/assets/images/hm-hdr-call-icon.webp"
                                alt="header call icon" width="18px" height="18px"><span>(916) 287-3337</span></a> </div>
                </div>
            </div>
        </header>