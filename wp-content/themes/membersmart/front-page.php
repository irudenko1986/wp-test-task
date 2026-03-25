<?php get_header(); ?>

<section class="page-wrap">
    
    <?php if (!is_front_page()):?>
        <div class="ms-page-title"><?php the_title(); ?></div>
    <?php endif; ?>

    <?php get_template_part('template-parts/section', 'content'); ?>

</section>

<?php get_footer(); ?>
