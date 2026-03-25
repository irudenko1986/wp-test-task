<?php
    $subtitle = get_field('hero_banner_subtitle');
    $title = get_field('hero_banner_title');
    $description = get_field('hero_banner_description');
    $button_name = get_field('hero_banner_button_name');
    $button_link = get_field('hero_banner_button_link');
?>

<div class="homepage-hero-banner-container">
    <div class="homepage-hero-banner">
        <div class="hero-banner-video-container">
            <iframe
                src="https://player.vimeo.com/video/1049950294?h=a19a973fb8&amp;background=1&amp;autoplay=1&amp;loop=1&amp;byline=0&amp;title=0"
                frameborder="0" webkitallowfullscreen mozallowfullscreen allowfullscreen
                class="lazyloaded"
                data-load-mode="1">
            </iframe>
        </div>

        <img src="https://membersmart.ai/wp-content/uploads/2025/02/ms-hero-banner-logo.svg" 
             alt="ms-logo" 
             class="hero-banner-logo">

        <?php if (!empty($subtitle)) : ?>
            <div class="hero-banner-subtitle">
                <?php echo esc_html($subtitle); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($title)) : ?>
            <div class="hero-banner-title">
                <?php echo esc_html($title); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($description)) : ?>
            <div class="hero-banner-description">
                <?php echo esc_html($description); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($button_name) && !empty($button_link)) : ?>
            <a href="<?php echo esc_url($button_link); ?>" class="ms-btn ms-brand-btn">
                <?php echo esc_html($button_name); ?>
            </a>
        <?php endif; ?>
    </div>
</div>
