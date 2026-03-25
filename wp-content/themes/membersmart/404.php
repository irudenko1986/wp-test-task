<?php get_header(); ?>

<div class="internal-page-hero-banner page-404-wrapper">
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

    <div class="internal-page-hero-banner-title">
        Error
    </div>
    <div class="internal-page-hero-banner-description">
        Sorry, the page you were looking for doesn't exist.
    </div>
    <div class="page-404-title">
        <h1>404</h1>
    </div>
    <a href="https://membersmart.ai/" class="ms-btn ms-brand-btn">Go Back</a>
</div>

<?php get_footer(); ?>
