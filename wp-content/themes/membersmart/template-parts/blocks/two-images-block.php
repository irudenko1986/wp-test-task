<?php
    $first_image = get_field('first_image');
    $second_image = get_field('second_image');
?> 

<?php if ($first_image || $second_image): ?>
    <div class="block-two-img-wrapper posts-content-block">
        <?php if (!empty($first_image['url'])): ?>
            <img src="<?php echo esc_url($first_image['url']); ?>" alt="<?php echo esc_attr($first_image['alt'] ?? ''); ?>">
        <?php endif; ?>

        <?php if (!empty($second_image['url'])): ?>
            <img src="<?php echo esc_url($second_image['url']); ?>" alt="<?php echo esc_attr($second_image['alt'] ?? ''); ?>">
        <?php endif; ?>
    </div>
<?php endif; ?>
