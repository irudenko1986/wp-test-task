<?php if (have_posts()): ?>
    <div class="case-studies-section ms-page-section">
        <div class="ms-container">
            <div class="ms-page-title">
                Our cases
            </div>
            <div class="case-studies-wrapper">
                <?php while (have_posts()): the_post(); ?>
                    <div class="case-studies-tile">
                        <div class="case-studies-tile-header">
                            <div class="case-studies-tile-title">
                                <?php the_field('case_studies_tile_title'); ?>
                            </div>
                        </div>
                        <div class="case-studies-tile-body">
                            <div class="case-studies-tile-image">
                                <?php if (has_post_thumbnail()): ?>
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_post_thumbnail('full', ['alt' => get_the_title()]); ?>
                                    </a>
                                <?php else: ?>
                                    <img src="<?php echo get_template_directory_uri(); ?>/images/default-thumbnail.jpg" alt="default image">
                                <?php endif; ?>
                            </div>
                            <div class="case-studies-tile-description">
                                <?php the_field('case_studies_tile_description'); ?>
                            </div>
                            <a href="<?php the_permalink(); ?>" class="ms-btn ms-neutral-btn">Read More</a>
                        </div>
                        <div class="case-studies-tile-footer">
                            <div class="case-studies-tile-industry">
                                <?php the_field('case_studies_tile_industry'); ?>
                            </div>
                            <div class="case-studies-tile-people">
                                <?php the_field('case_studies_tile_people'); ?>
                            </div>
                            <div class="case-studies-tile-location">
                                <?php the_field('case_studies_tile_location'); ?>
                            </div> 
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
<?php else: ?>
    <p>No case studies available.</p>
<?php endif; ?>
