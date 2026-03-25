<?php
    $block_title = get_field('pager_block_title');
    $block_description = get_field('pager_block_description');
    $button_name = get_field('pager_block_button_name');
    $img_desktop = get_field('pager_block_img_desktop');
    $img_mobile = get_field('pager_block_img_mobile');

    $img_desktop_url = $img_desktop ? esc_url($img_desktop['url']) : '';
    $img_mobile_url = $img_mobile ? esc_url($img_mobile['url']) : '';
?>

<div class="get-your-ms-pager-section ms-page-section">
    <div class="ms-container">
        <div class="ms-page-title">
            <?php echo esc_html($block_title);?>
        </div>
        <div class="get-your-ms-pager-wrapper">
            <div class="get-your-ms-pager-wrapper-content">
                <?php echo esc_html($block_description);?>
            </div>
            <?php if ($button_name): ?>
                <button id="download-pager-btn" class="ms-btn ms-brand-btn">
                    <?php echo esc_html($button_name);?>
                </button>
            <?php endif; ?>
            <div id="download-pager-form" style="display: none;">
                <?= do_shortcode('[contact-form-7 id="0d8cd26" title="Download Pager Form"]') ?>
            </div>
        </div>
    </div>
</div>
