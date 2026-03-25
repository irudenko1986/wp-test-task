<?php
    $title = get_field('title');
    $description = get_field('description');
?>

<?php if ($title || $description): ?>
    <div class="remember-block-wrapper posts-content-block">
        <?php if (!empty($title)): ?>
            <div class="remember-block-title">
                <?php echo esc_html($title); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($description)): ?>
            <div class="remember-block-description">
                <?php echo esc_html($description); ?>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>
