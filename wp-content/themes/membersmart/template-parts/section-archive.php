<?php if( have_posts() ): ?>
    <div class="blog-page-tile-section ms-page-section">
        <div class="ms-container">
            <div class="ms-tiles-wrapper">
                <?php while( have_posts() ): the_post(); ?>
                    <div class="ms-tile-item">
                        <div class="ms-tile-item-header">
                            <div class="ms-tile-item-date">
                                <?php echo get_the_date('F j, Y'); ?>
                            </div>
                            <div class="ms-tile-item-time">
                                <?php
                                    $word_count = str_word_count(strip_tags(get_the_content()));
                                    $reading_time = ceil($word_count / 200);
                                    echo $reading_time . ' min read';
                                ?>
                            </div>
                        </div>
                        <div class="ms-tile-item-image">
                            <?php if( has_post_thumbnail() ): ?>
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail('blog-list-image', ['alt' => get_the_title()]); ?>
                                </a>
                            <?php else: ?>
                                <img src="<?php echo get_template_directory_uri(); ?>/images/default-thumbnail.jpg" alt="default image">
                            <?php endif; ?>
                        </div>
                        <div class="ms-tile-item-title">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </div>
                        <!-- <a href="<?php the_permalink(); ?>" class="watch-tile-btn ms-btn ms-neutral-btn">Read more</a> -->
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
<?php else: ?>
    <p>There is no posts</p>
<?php endif; ?>
