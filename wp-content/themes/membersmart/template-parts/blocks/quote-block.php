<?php
    $quote_block_text = get_field('quote_block_text');
    $quote_icon = get_field('quote_icon');
?>

<?php if (!empty($quote_block_text)): ?>
    <div class="quote-block-wrapper posts-content-block">
        <?php if (!empty($quote_icon['url'])): ?>
            <img class="quote-icon" src="<?php echo esc_url($quote_icon['url']); ?>" alt="<?php echo esc_attr($quote_icon['alt'] ?? 'Quote icon'); ?>">
        <?php endif; ?>

        <div class="quote-block-text">
            <?php echo esc_html($quote_block_text); ?>
        </div>
    </div>
<?php endif; ?>

