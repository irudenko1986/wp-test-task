<?php get_header(); ?>

<section class="page-wrap">
    <?php 
    if (!is_page(['features', 'get-your-personalized-demo', 'contact', 'privacy-policy', 'equality-diversity-and-human-rights-policy', 'news', 'content-library'])) : ?>
        <div class="ms-page-title"><?php the_title(); ?></div>
    <?php endif; ?>

    <div class="main-content-wrapper">
        <?php get_template_part('template-parts/section', 'content'); ?>
    </div>
</section>

<?php get_footer(); ?>
