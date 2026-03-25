<?php
    $image = get_field('ebook_tile_image');
    $title = get_field('ebook_tile_title');
    $description = get_field('ebook_tile_description');
    $resource = get_field('ebook_tile_resource');
    $button_id = get_field('ebook_tile_button_id');
?>

<div class="ebook-tiles-wrapper">
    <?php if ($title && $image): ?>
    <div class="ebook-tile-item">
        <div class="ebook-tile-img">
            <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" class="ebook-tile-img">
        </div>
        <div class="ebook-tile-content">
            <div class="ebook-tile-title">
                <?php echo esc_html($title); ?>
            </div>
            <div class="ebook-tile-description">
                <?php echo esc_html($description); ?>
            </div>
            <div class="ebook-tile-button-wrapper">
                <div class="ebook-tile-resource">
                    <?php echo esc_html($resource); ?>
                </div>
                <button 
                    class="ms-btn ms-brand-btn" 
                    <?php if ($button_id): ?> data-button-id="<?php echo esc_attr($button_id); ?>"<?php endif; ?>
                >
                    Download now
                </button>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>