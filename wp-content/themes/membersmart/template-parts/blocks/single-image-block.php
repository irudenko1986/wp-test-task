<?php
    $single_image = get_field('single_image');
?>

<?php if (!empty($single_image['url'])): ?>
    <div class="single-img-block posts-content-block">
        <img src="<?php echo esc_url($single_image['url']); ?>" alt="<?php echo esc_attr($single_image['alt'] ?? ''); ?>">
    </div>
<?php endif; ?>
