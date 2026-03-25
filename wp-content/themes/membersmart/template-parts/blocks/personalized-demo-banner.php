<?php
    $personalized_demo_title = get_field('personalized_demo_title');
    $personalized_demo_description = get_field('personalized_demo_description');
    $personalized_demo_button_name = get_field('personalized_demo_button_name');
    $personalized_demo_button_link = get_field('personalized_demo_button_link');
?>

<?php if ($personalized_demo_title || $personalized_demo_description || $personalized_demo_button_name): ?>
    <div class="personalized-demo-section ms-page-section ms-full-width-bg">
        <div class="ms-container">
            <div class="personalized-demo-wrapper">
                <?php if (!empty($personalized_demo_title)): ?>
                    <div class="personalized-demo-title">
                        <?php echo esc_html($personalized_demo_title); ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($personalized_demo_description)): ?>
                    <div class="personalized-demo-description">
                        <?php echo esc_html($personalized_demo_description); ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($personalized_demo_button_name) && !empty($personalized_demo_button_link)): ?>
                    <a href="<?php echo esc_url($personalized_demo_button_link); ?>" class="ms-btn ms-brand-btn">
                        <?php echo esc_html($personalized_demo_button_name); ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php endif; ?>
