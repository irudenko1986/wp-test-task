<?php
    $title = get_field('download_files_block_title');
    $description = get_field('download_files_block_description');
    $button_name = get_field('download_files_block_button_name');
?>

<div class="revenue-playbook-section ms-page-section">
    <div class="ms-container">
        <?php if ($title): ?>
            <div class="ms-page-title">
                <?php echo esc_html($title); ?>
            </div>
        <?php endif; ?>
        <div class="revenue-playbook-wrapper">
            <div class="revenue-playbook-wrapper-content">
                <?php if ($description): ?>
                    <?php echo esc_html($description); ?>
                <?php endif; ?>
            </div>
            <?php if ($button_name): ?>
                <button id="download-ebook-btn" class="ms-btn ms-brand-btn">
                    <?php echo esc_html($button_name);?>
            </button>
            <?php endif; ?>
            <div id="download-ebook-form" style="display: none;">
                <?= do_shortcode('[contact-form-7 id="bc62ba5" title="Download Ebook Form"]') ?>
            </div>
        </div>
    </div>
</div>
