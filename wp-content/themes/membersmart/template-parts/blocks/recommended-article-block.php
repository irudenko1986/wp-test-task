<?php
    $recommended_article_title = get_field('recommended_article_title');
    $recommended_article_description = get_field('recommended_article_description');
    $recommended_article_image = get_field('recommended_article_image');
    $recommended_article_date = get_field('recommended_article_date');
    $recommended_article_time = get_field('recommended_article_time');
    $recommended_article_link = get_field('recommended_article_link');
?>

<?php if ($recommended_article_title || $recommended_article_description || $recommended_article_image || $recommended_article_date || $recommended_article_time): ?>
    <div class="recommended-article-wrapper posts-content-block">
        <div class="recommended-article-main-content">
            <div class="recommended-article-content">
                <?php if (!empty($recommended_article_title)): ?>
                    <div class="recommended-article-title">
                        <?php if (!empty($recommended_article_link)): ?>
                            <a href="<?php echo esc_url($recommended_article_link); ?>" target="_blank" rel="noopener noreferrer">
                        <?php endif; ?>
                                <?php echo esc_html($recommended_article_title); ?>
                        <?php if (!empty($recommended_article_link)): ?>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($recommended_article_description)): ?>
                    <div class="recommended-article-description">
                        <?php echo esc_html($recommended_article_description); ?>
                    </div>
                <?php endif; ?>
            </div>

            <?php if (!empty($recommended_article_image['url'])): ?>
                <div class="recommended-article-img">
                    <?php if (!empty($recommended_article_link)): ?>
                        <a href="<?php echo esc_url($recommended_article_link); ?>" target="_blank" rel="noopener noreferrer">
                    <?php endif; ?>
                        <img src="<?php echo esc_url($recommended_article_image['url']); ?>" alt="<?php echo esc_attr($recommended_article_image['alt'] ?? ''); ?>">
                    <?php if (!empty($recommended_article_link)): ?>
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <?php if (!empty($recommended_article_date) || !empty($recommended_article_time)): ?>
            <div class="recommended-article-footer">
                <?php if (!empty($recommended_article_date)): ?>
                    <div class="recommended-article-date">
                        <?php echo esc_html($recommended_article_date); ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($recommended_article_time)): ?>
                    <div class="recommended-article-time">
                        <?php echo esc_html($recommended_article_time); ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>
