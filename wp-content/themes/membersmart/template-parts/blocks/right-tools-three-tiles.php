<?php
    $section_title = get_field('tools_section_title');
    $tools_tiles = get_field('tools_tiles') ?: []; 
    $button_name = get_field('button_name');
    $button_link = get_field('button_link');
    $full_width_bg = get_field('full_width_bg');
    $section_bg_color = get_field('section_bg_color');
    
    $bg_color_value = explode(' ', $section_bg_color)[0];
    $bg_class = ($bg_color_value === 'gray') ? 'bg-gray' : 'bg-white';
?>

<?php if ($section_title || !empty($tools_tiles)) : ?>
    <div class="homepage-right-tools-section ms-page-section <?php echo $full_width_bg ? 'ms-full-width-bg' : ''; ?> <?php echo esc_attr($bg_class); ?>">
        <div class="ms-container">
            <?php if (!empty($section_title)) : ?>
                <div class="ms-page-title"><?php echo esc_html($section_title); ?></div>
            <?php endif; ?>

            <?php if (!empty($tools_tiles)) : ?>
                <div class="tools-tiles-wrapper">
                    <?php foreach ($tools_tiles as $tile) :
                        $icon = $tile['icon'] ?? '';
                        $title = $tile['title'] ?? '';
                        $description = $tile['description'] ?? '';
                        
                        $icon_url = is_array($icon) && isset($icon['url']) ? esc_url($icon['url']) : '';
                    ?>
                        <div class="tools-tile-item">
                            <?php if (!empty($icon_url)) : ?>
                                <img src="<?php echo $icon_url; ?>" class="tools-tile-item-icon" alt="tile-icon">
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

            <?php if (!empty($button_name) && !empty($button_link)) : ?>
                <a href="<?php echo esc_url($button_link); ?>" class="ms-btn ms-neutral-btn">
                    <?php echo esc_html($button_name); ?>
                </a>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>
