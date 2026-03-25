<?php
    $title = get_field('download_ebook_banner_title');
    $description = get_field('download_ebook_banner_description');
    $button_name = get_field('download_ebook_banner_button_name');
    $button_link = get_field('download_ebook_banner_button_link');
?>

<div class="download-ebook-section ms-page-section">
    <div class="ms-container">
        <?php if ($title): ?>
            <div class="ms-page-title">
                <?php echo esc_html($title); ?>
            </div>
        <?php endif; ?>
        <div class="download-ebook-banner-wrapper">
            <div class="download-ebook-banner-wrapper-content">
                <?php if ($description): ?>
                    <?php echo esc_html($description); ?>
                <?php endif; ?>
            </div>
            <?php if ($button_name && $button_link): ?>
                <a href="<?php echo esc_url($button_link); ?>" class="ms-btn ms-brand-btn">
                    <?php echo esc_html($button_name); ?>
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>
