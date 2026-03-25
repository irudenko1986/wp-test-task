<div class="contact-us-section ms-page-section">
    <div class="ms-container">
        <div class="contact-tiles-wrapper">
            <div class="contact-tile">
                <div class="contact-tile-icon">
                    <img src="https://membersmart.ai/wp-content/uploads/2025/03/contact-sales-icon.svg" alt="contact-tile-icon">
                </div>
                <div class="contact-tile-title">
                    <?php 
                    if ($sales_tile_title = get_field('sales_tile_title')) {
                        echo esc_html($sales_tile_title); 
                    } 
                    ?>
                </div>
                <div class="contact-tile-subtitle">
                    <?php 
                    if ($sales_tile_subtitle = get_field('sales_tile_subtitle')) {
                        echo esc_html($sales_tile_subtitle); 
                    } 
                    ?>
                </div>
                <button id="contact-sales-button" class="ms-btn ms-brand-btn">Talk to Sales</button>
                <div id="contact-sales-form" style="display: none;">
                    <?= do_shortcode('[contact-form-7 id="982b6b1" title="Contact Sales Form"]') ?>
                </div>
            </div>
            <div class="contact-tile">
                <div class="contact-tile-icon">
                    <img src="https://membersmart.ai/wp-content/uploads/2025/03/contact-support-icon.svg" alt="contact-tile-icon">
                </div>
                <div class="contact-tile-title">
                    <?php 
                    if ($support_tile_title = get_field('support_tile_title')) {
                        echo esc_html($support_tile_title); 
                    } 
                    ?>
                </div>
                <div class="contact-tile-subtitle">
                    <?php 
                    if ($support_tile_subtitle = get_field('support_tile_subtitle')) {
                        echo esc_html($support_tile_subtitle); 
                    } 
                    ?>
                </div>
                <button id="contact-support-button" class="ms-btn ms-brand-btn">Talk to Support</button>
                <div id="contact-support-form" style="display: none;">
                    <?= do_shortcode('[contact-form-7 id="35efbba" title="Contact Support Form"]') ?>
                </div>
            </div>
        </div>
    </div>
</div>
