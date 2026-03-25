<?php 
    $section_title = get_field('section_title'); 
    $tiles = get_field('tiles');
?>

<div class="our-achievements-section ms-page-section ms-full-width-bg">
    <div class="ms-container">
        <?php if ($section_title) : ?>
            <div class="ms-page-title">
                <?php echo esc_html($section_title); ?>
            </div>
        <?php endif; ?>

        <?php if ($tiles) : ?>
            <div class="our-achievements-wrapper">
                <?php foreach ($tiles as $tile) : 
                    $icon = $tile['tile_icon']['url'] ?? '';
                    $icon_alt = $tile['tile_icon']['alt'] ?? '';
                    $title = $tile['tile_title'];
                    $description = $tile['tile_description'];
                ?>
                    <div class="achievement-tile-item">
                        <?php if ($icon) : ?>
                            <img src="<?php echo esc_url($icon); ?>" class="achievement-tile-icon" alt="<?php echo esc_attr($icon_alt ?: $title); ?>">
                        <?php endif; ?>

                        <div class="achievement-tile-item-content">
                            <?php if ($title) : ?>
                                <div class="achievement-tile-item-title">
                                    <?php echo esc_html($title); ?>
                                </div>
                            <?php endif; ?>

                            <?php if ($description) : ?>
                                <div class="achievement-tile-item-description">
                                    <?php echo esc_html($description); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
