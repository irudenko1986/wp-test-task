<?php

/**
 * The header for our theme
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Membersmart
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0">
	<?php wp_head(); ?> 
	<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-5T9DJQZ6');</script>
<!-- End Google Tag Manager -->
</head>

<header class="header">
        <div class="header-container">
            <div class="header__left">
                 <a href="https://membersmart.ai/">
                    <img class="header-logo-img" src="<?php echo get_template_directory_uri(); ?>/assets/images/Footer/ms-logo.svg" alt="ms-logo">
                </a>
                <!-- <a href="https://appexchange.salesforce.com/appxConsultingListingDetail?listingId=a0N3A00000E8VCNUA3&legacy=true" target="_blank">
                    <img class="header-logo-img" src="<?php echo get_template_directory_uri(); ?>/assets/images/Footer/partner-logo.svg" alt="partner-logo">
                </a>  -->
            </div>
            <nav class="nav">
                    <?php wp_nav_menu(array(
                        'theme_location' => 'header-menu',
                        'menu_class'     => 'nav__list',
                        'container'      => false,
                        'fallback_cb'    => false,
                        'depth'          => 2,
                        'items_wrap'     => '<ul class="%2$s">%3$s</ul>'
                    )); ?>
                <!-- <a href="https://membersmart.ai/get-your-personalized-demo/" class="ms-btn ms-brand-btn">Request a Demo</a> -->
            </nav>

            <div class="burger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
</header>

<div class="mobile-menu">
    <div class="mobile-menu__header">
    <div class="header__left">
            <a href="https://membersmart.ai/">
                <img class="header-logo-img" src="<?php echo get_template_directory_uri(); ?>/assets/images/Footer/ms-logo.svg" alt="ms-logo">
            </a>
            <a href="https://appexchange.salesforce.com/appxConsultingListingDetail?listingId=a0N3A00000E8VCNUA3&legacy=true" target="_blank">
                <img class="header-logo-img" src="<?php echo get_template_directory_uri(); ?>/assets/images/Footer/partner-logo.svg" alt="partner-logo">
            </a>
        </div>
        <button class="close-menu">&times;</button>
    </div>
    <ul class="mobile-menu__list">
        <?php wp_nav_menu(array(
            'theme_location' => 'header-menu',
            'menu_class'     => 'nav__list',
            'container'      => false,
            'fallback_cb'    => false
        )); ?>
    </ul>
    <a href="https://membersmart.ai/get-your-personalized-demo/" class="ms-btn ms-brand-btn">Request a Demo</a>
    
</div>

<body <?php body_class(); ?>>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5T9DJQZ6"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->