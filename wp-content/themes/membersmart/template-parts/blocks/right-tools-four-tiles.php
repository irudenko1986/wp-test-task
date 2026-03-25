<?php
    $section_title = get_field('tools_section_title');
    $tools_tiles = get_field('tools_tiles') ?: []; 
?>

<?php if ($section_title || !empty($tools_tiles)) : ?>
    <div class="ac-ms-highlights-section ms-page-section">
        <div class="ms-container">
            <?php if (!empty($section_title)) : ?>
                <div class="ms-page-title"><?php echo esc_html($section_title); ?></div>
            <?php endif; ?>

            <?php if (!empty($tools_tiles)) : ?>
                <div class="tools-tiles-wrapper">
                    <?php foreach ($tools_tiles as $tile) :
                        // Извлечение URL иконки
                        $icon = isset($tile['icon']['url']) ? $tile['icon']['url'] : '';
                        $title = $tile['title'] ?? '';
                        $description = $tile['description'] ?? '';
                    ?>
                        <div class="tools-tile-item">
                            <?php if (!empty($icon)) : ?>
                                <img src="<?php echo esc_url($icon); ?>" class="tools-tile-item-icon" alt="<?php echo esc_attr($tile['icon']['alt'] ?? 'tile-icon'); ?>">
                            <?php endif; ?>
                            <?php if (!empty($title)) : ?>
                                <div class="tools-tile-item-title"><?php echo esc_html($title); ?></div>
                            <?php endif; ?>
                            <?php if (!empty($description)) : ?>
                                <div class="tools-tile-item-description"><?php echo esc_html($description); ?></div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>
