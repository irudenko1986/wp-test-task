<?php
    $title = get_field('title');
    $button_name = get_field('questions_button_name');
    $button_link = get_field('questions_button_link');
    $full_width_bg = get_field('full_width_bg');
?>

<div class="contact-page-question-section ms-page-section <?php echo $full_width_bg ? 'ms-full-width-bg' : ''; ?>">
    <div class="ms-container">
        <div class="question-section-wrapper">
            <?php if ($title) : ?>
                <div class="question-section-title">
                    <?php echo esc_html($title); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($button_name && $button_link) : ?>
                <a href="<?php echo esc_url($button_link); ?>" class="ms-btn ms-brand-btn">
                    <?php echo esc_html($button_name); ?>
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>