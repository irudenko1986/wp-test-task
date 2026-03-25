<?php
    $partner_logo = get_field('sf_partners_logo'); 
    if ($partner_logo && is_array($partner_logo)) {
        $partner_logo = $partner_logo['url'];
    }
    $partners_title = get_field('sf_partners_title');  
    $partner_description = get_field('sf_partners_description'); 

    if ($partner_logo || $partners_title || $partner_description): ?>
        <div class="salesforce-partners-section ms-page-section">
            <div class="ms-container">
                <div class="sf-partners-wrapper">
                    <?php if ($partner_logo): ?>
                        <div class="sf-partners-logo">
                            <img src="<?php echo esc_url($partner_logo); ?>" alt="Salesforce Partner Logo">
                        </div>
                    <?php endif; ?>
                    <div class="sf-partners-content">
                        <?php if ($partners_title): ?>
                            <div class="sf-partners-title">
                                <?php echo esc_html($partners_title); ?>
                            </div>
                        <?php endif; ?>
                        <?php if ($partner_description): ?>
                            <div class="sf-partners-description">
                                <?php echo wp_kses_post($partner_description); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
<?php endif; ?>