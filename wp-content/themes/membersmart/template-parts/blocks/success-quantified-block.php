<?php
$title = get_field('success_quantified_block_title');

$tiles = [];
for ($i = 1; $i <= 4; $i++) {
    $tiles[] = [
        'img' => get_field("tile-{$i}-img"),
        'title' => get_field("tile-{$i}-title"),
        'description' => get_field("tile-{$i}-description"),
    ];
}

if ($title || !empty(array_filter($tiles, fn($tile) => $tile['title'] || $tile['description']))):
?>
<div class="success-quantified-section ms-page-section">
    <div class="ms-container">
        <div class="success-quantified-wrapper">
            <div class="ms-page-title">
                <?php echo esc_html($title); ?>
            </div>
            <div class="success-quantified-tiles-wrapper">
                <?php foreach ($tiles as $tile): ?>
                    <?php if ($tile['title'] || $tile['description']): ?>
                        <div class="success-quantified-tile-item">
                            <?php if ($tile['img']): ?>
                                <img src="<?php echo esc_url($tile['img']['url']); ?>" 
                                     class="success-quantified-tile-icon" 
                                     alt="<?php echo esc_attr($tile['img']['alt']); ?>">
                            <?php endif; ?>
                            
                            <div class="success-quantified-tile-item-content">
                                <div class="success-quantified-tile-item-title">
                                    <?php echo esc_html($tile['title']); ?>
                                </div>
                                <div class="success-quantified-tile-item-description">
                                    <?php echo esc_html($tile['description']); ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>
