<?php
    $title = get_field('title');
    $logos = get_field('customers_logos');
?>

<div class="our-customers-section ms-page-section ms-full-width-bg">
    <div class="ms-container">
        <div class="our-customers-wrapper">
            <?php if (!empty($title)) : ?>
                <div class="ms-page-title">
                    <?php echo esc_html($title); ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($logos) && is_array($logos)) : ?>
                <div class="our-customers-tiles-wrapper">
                    <?php foreach ($logos as $logo) : 
                        $logo_url = is_array($logo) && isset($logo['logo']['url']) ? esc_url($logo['logo']['url']) : '';
                        if ($logo_url): ?>
                        <div class="our-customers-tile-item">
                            <img src="<?php echo $logo_url; ?>" class="our-customers-tile-item-img" alt="customer-logo">
                        </div>
                    <?php endif; endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
