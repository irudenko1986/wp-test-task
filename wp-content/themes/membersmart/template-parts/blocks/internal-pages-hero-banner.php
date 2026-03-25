<?php
    $internal_hero_banner_title = get_field('internal_hero_banner_title');
    $internal_hero_banner_description = get_field('internal_hero_banner_description');
    $internal_hero_banner_button_name = get_field('internal_hero_banner_button_name');
    $internal_hero_banner_button_link = get_field('internal_hero_banner_button_link');
?>

<div class="internal-page-hero-banner">
    <div class="breadcrubms-wrapper">
        <a href="<?php echo home_url(); ?>" class="breadcrumbs-home-link">Home</a>

        <?php if (is_singular('post')): ?>
            <?php
            $category = get_the_category();
            if (!empty($category)) {
                $category_link = get_category_link($category[0]->term_id);
                echo '<a href="' . esc_url($category_link) . '" class="breadcrumbs-active-link">' . esc_html($category[0]->name) . '</a>';
            }
            ?>
        <?php elseif (is_singular('page') && !is_front_page()): ?>
            <span class="breadcrumbs-last-link"><?php echo get_the_title(); ?></span>
        <?php elseif (is_archive()): ?>
            <span class="breadcrumbs-last-link"><?php the_archive_title(); ?></span>
        <?php elseif (is_404()): ?>
            <span class="breadcrumbs-last-link">Page Not Found</span>
        <?php endif; ?>
    </div>



    <?php if (!empty($internal_hero_banner_title)): ?>
        <div class="internal-page-hero-banner-title">
            <h1><?php echo esc_html($internal_hero_banner_title); ?></h1>
        </div>
    <?php endif; ?>

    <?php if (!empty($internal_hero_banner_description)): ?>
        <div class="internal-page-hero-banner-description">
            <?php echo esc_html($internal_hero_banner_description); ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($internal_hero_banner_button_name) && !empty($internal_hero_banner_button_link)): ?>
        <a href="<?php echo esc_url(trim($internal_hero_banner_button_link)); ?>" class="ms-btn ms-brand-btn">
            <?php echo esc_html($internal_hero_banner_button_name); ?>
        </a>
    <?php endif; ?>
</div>
