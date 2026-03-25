<?php 
    $title = get_field('news_tile_title');
    $description = get_field('news_tile_description');
    $button_name = get_field('news_tile_button_name');
    $button_link = get_field('news_tile_button_link');
    $image_right = get_field('news_tile_image_right');
    $image_left = get_field('news_tile_image_left');
    $event = get_field('news_tile_event');
    $date = get_field('news_tile_date');
    $place = get_field('news_tile_place');
    
    $image = $image_right ? $image_right : $image_left;
    $image_position = $image_right ? 'news-image-right' : ($image_left ? 'news-image-left' : '');
?>

<?php if ($title && $image) : ?>
    <div class="news-section">
        <div class="ms-container">
            <div class="news-tile-wrapper">
                <div class="news-tile-wrapper-header">
                    <div class="news-tile-title">
                        <?php echo esc_html($title); ?>
                    </div>
                </div>
                <div class="news-tile-wrapper-body <?php echo esc_attr($image_position); ?>">
                    <?php if ($image_position === 'news-image-left') : ?>
                        <div class="news-tile-body-image">
                            <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>">
                        </div>
                    <?php endif; ?>
                    <div class="news-tile-body-content">
                        <div class="news-tile-description">
                            <?php echo esc_html($description); ?>
                        </div>
                        <?php if ($button_name && $button_link) : ?>
                            <a href="<?php echo esc_url($button_link); ?>" class="news-register-btn ms-btn ms-brand-btn" target="_blank">
                                <?php echo esc_html($button_name); ?>
                            </a>
                        <?php endif; ?>
                    </div>
                    <?php if ($image_position === 'news-image-right') : ?>
                        <div class="news-tile-body-image">
                            <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>">
                        </div>
                    <?php endif; ?>
                </div>
                <div class="news-tile-wrapper-footer">
                    <div class="news-tile-date-info-wrapper">
                        <div class="news-tile-event">
                            <?php echo esc_html($event); ?>
                        </div>
                        <div class="news-tile-date">
                            <?php echo esc_html($date); ?>
                        </div>
                        <div class="news-tile-place">
                            <?php echo esc_html($place); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>