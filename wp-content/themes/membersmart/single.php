<?php get_header();?>

<section>
    <div class="posts-content-container">

        <div class="breadcrubms-wrapper">
            <a href="<?php echo home_url(); ?>" class="breadcrumbs-home-link">Home</a>

            <?php
            // Проверяем, что это кастомный пост-тайп "blog" (замени 'blog' на свой CPT)
            if (is_singular('blog')): 
                $blog_archive_link = get_post_type_archive_link('blog');
                
                if ($blog_archive_link): 
                    echo ' <a href="' . esc_url($blog_archive_link) . '" class="breadcrumbs-active-link">Blog</a>';
                endif;

                echo ' <span class="breadcrumbs-last-link">' . get_the_title() . '</span>';
            endif;
            ?>
        </div>

        <h1><?php the_title(); ?></h1>

        <?php if(has_post_thumbnail()):?>
            <img src="<?php the_post_thumbnail_url('blog-single-image');?>" alt="<?php the_title();?>" class="single-post-image">
        <?php endif;?>

        <div class="post-content">
            <?php the_content(); ?>
        </div>
    </div>
</section>

<?php get_footer();?>
