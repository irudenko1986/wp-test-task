<?php
    $full_width_bg = get_field('full_width_bg');
?>

<div class="tailored-benefits-section ms-page-section <?php echo $full_width_bg ? 'ms-full-width-bg' : ''; ?>">
    <div class="ms-container">
        <div class="ms-page-title">
            Tailored Benefits for Your Industry
        </div>
        <div class="tailored-benefits-switch-buttons-wrapper">
            <button class="tailored-benefits-switch-button" data-target="associations">For Associations</button>
            <button class="tailored-benefits-switch-button" data-target="nonprofits">For Non-profits</button>
        </div>
        <div class="tailored-benefits-content-wrapper">

            <div class="tailored-benefits-changed-content" id="associations-content">
                <div class="higher-education-title">
                    <?php if ($associations_title = get_field('associations_title')): ?>
                        <?= esc_html($associations_title); ?>
                    <?php endif; ?>
                </div>
                <p class="higher-education-subtitle">
                    <?php if ($associations_subtitle_1 = get_field('associations_subtitle_1')): ?>
                        <?= esc_html($associations_subtitle_1); ?>
                    <?php endif; ?>
                </p>
                <p class="higher-education-subtitle">
                    <?php if ($associations_subtitle_2 = get_field('associations_subtitle_2')): ?>
                        <?= esc_html($associations_subtitle_2); ?>
                    <?php endif; ?>
                </p>
                <div class="tailored-benefits-content-wrapper-section">
                    <div class="tailored-benefits-content-img">
                        <?php if ($associations_image = get_field('associations_image')): ?>
                            <img src="<?= esc_url($associations_image['url']); ?>" alt="tailored-benefits-img">
                        <?php endif; ?>
                    </div>
                    <div class="tailored-benefits-content">
                        <ul>
                            <?php
                            $associations_content = get_field('associations_content');
                            if ($associations_content):
                                $items = explode("\n", trim($associations_content));
                                foreach ($items as $item):
                                    if (!empty(trim($item))):
                            ?>
                                        <li><?= esc_html($item); ?></li>
                            <?php
                                    endif;
                                endforeach;
                            endif;
                            ?>
                        </ul>
                        <?php
                        $associations_button_name = get_field('associations_button_name');
                        $associations_button_link = get_field('associations_button_link');
                        if ($associations_button_name && $associations_button_link):
                        ?>
                            <a href="<?= esc_url($associations_button_link); ?>" class="ms-btn ms-neutral-btn">
                                <?= esc_html($associations_button_name); ?>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="tailored-benefits-changed-content" id="nonprofits-content" style="display: none;">
                <div class="higher-education-title">
                    <?php if ($nonprofits_title = get_field('nonprofits_title')): ?>
                        <?= esc_html($nonprofits_title); ?>
                    <?php endif; ?>
                </div>
                <p class="higher-education-subtitle">
                    <?php if ($nonprofits_subtitle_1 = get_field('nonprofits_subtitle_1')): ?>
                        <?= esc_html($nonprofits_subtitle_1); ?>
                    <?php endif; ?>
                </p>
                <p class="higher-education-subtitle">
                    <?php if ($nonprofits_subtitle_2 = get_field('nonprofits_subtitle_2')): ?>
                        <?= esc_html($nonprofits_subtitle_2); ?>
                    <?php endif; ?>
                </p>

                <div class="tailored-benefits-content-wrapper-section">
                    <div class="tailored-benefits-content-img">
                        <?php if ($nonprofits_image = get_field('nonprofits_image')): ?>
                            <img src="<?= esc_url($nonprofits_image['url']); ?>" alt="nonprofit-benefits-img">
                        <?php endif; ?>
                    </div>
                    <div class="tailored-benefits-content">
                        <ul>
                            <?php
                            $nonprofits_content = get_field('nonprofits_content');
                            if ($nonprofits_content):
                                $items = explode("\n", trim($nonprofits_content));
                                foreach ($items as $item):
                                    if (!empty(trim($item))):
                            ?>
                                        <li><?= esc_html($item); ?></li>
                            <?php
                                    endif;
                                endforeach;
                            endif;
                            ?>
                        </ul>
                        <?php
                        $nonprofits_button_name = get_field('nonprofits_button_name');
                        $nonprofits_button_link = get_field('nonprofits_button_link');
                        if ($nonprofits_button_name && $nonprofits_button_link):
                        ?>
                            <a href="<?= esc_url($nonprofits_button_link); ?>" class="ms-btn ms-neutral-btn">
                                <?= esc_html($nonprofits_button_name); ?>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
