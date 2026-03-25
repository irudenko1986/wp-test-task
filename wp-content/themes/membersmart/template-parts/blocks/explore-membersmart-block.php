<?php
    $section_title = get_field('title');
    $section_description = get_field('description');
    $button_name = get_field('button_name');
    $button_link = get_field('button_link');
    $image = get_field('image');

    $image_url = $image ? esc_url($image['url']) : '';
?>

<div class="explore-ms-section ms-page-section">
    <div class="ms-container">
        <div class="ms-page-title explore-ms-section-title-mobile">
            <?php echo esc_html($section_title);?>
        </div>
        <div class="explore-ms-wrapper">
            <div class="explore-ms-content">
                <div class="ms-page-title explore-ms-section-title-desktop">
                    <?php echo esc_html($section_title);?>
                </div>
                <div class="explore-ms-content-description">
                    <?php echo esc_html($section_description);?>
                </div>
                <?php if ($button_name && $button_link): ?>
                    <a href="<?php echo esc_url($button_link); ?>" class="ms-btn ms-brand-btn">
                        <?php echo esc_html($button_name);?>
                    </a>
                <?php endif; ?>
            </div>
            <?php if ($image_url): ?>
                <img class="explore-ms-image" src="<?php echo $image_url; ?>" alt="explore-ms-img">
            <?php endif; ?>
        </div>
    </div>
</div>
