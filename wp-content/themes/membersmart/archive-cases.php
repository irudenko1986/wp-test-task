<?php get_header(); ?>

<section class="page-wrap">
    <div class="main-content-wrapper">

        <div class="internal-page-hero-banner">
            <div class="breadcrubms-wrapper">
                <a href="<?php echo home_url(); ?>" class="breadcrumbs-home-link">Home</a>
                <span class="breadcrumbs-last-link"><?php post_type_archive_title(); ?></span>
            </div>
            <div class="internal-page-hero-banner-title">
                <h1>Case Studies</h1>
            </div>

            <div class="internal-page-hero-banner-description">
                Real-life success stories from our customers — read how the MemberSmart team has helped them perfect their membership operations.
            </div>

            <!-- <a href="#" class="ms-btn ms-brand-btn"> 
                Subscribe 
            </a> -->
        </div>

        <?php get_template_part('template-parts/section', 'cases'); ?>

        <div class="pagination">
            <?php custom_pagination(); ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>
