<?php
    $text1 = get_field('text1');
    $text2 = get_field('text2');
    $title = get_field('title');
    $button_name = get_field('button_name');
    $button_link = get_field('button_link');
?>

<div class="lets-chat-section ms-page-section ms-full-width-bg">
    <div class="ms-container">
        <div class="lets-chat-wrapper">
            <div class="lets-chat-wrapper-description">
                <?php if (!empty($text1)) : ?>
                    <p><?php echo esc_html($text1); ?></p>
                <?php endif; ?>
                
                <?php if (!empty($text2)) : ?>
                    <p><?php echo esc_html($text2); ?></p>
                <?php endif; ?>
            </div>

            <?php if (!empty($title)) : ?>
                <div class="lets-chat-wrapper-title">
                    <?php echo esc_html($title); ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($button_name) && !empty($button_link)) : ?>
                <a href="<?php echo esc_url($button_link); ?>" class="ms-btn ms-brand-btn">
                    <?php echo esc_html($button_name); ?>
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>
