<?php
/**
 * The template for displaying the footer
 * @package Membersmart
 */
?>
<footer>
    <!-- <div class="footer-section ms-page-section">
        <div class="ms-container">
            <div class="footer-wrapper">
                <div class="footer-logo-wrapper">
                    <a href="https://membersmart.ai/">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/Footer/ms-logo.svg"
                            alt="ms-logo">
                    </a>
                    <a href="https://appexchange.salesforce.com/appxConsultingListingDetail?listingId=a0N3A00000E8VCNUA3&legacy=true" target="_blank">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/Footer/partner-logo.svg"
                            alt="partner-logo">
                    </a>
                    <a href="https://memberwise.org.uk/directory/ac-membersmart/" class="footer-bage" target="_blank">
                        <img class="footer-bage-img"
                            src="https://membersmart.ai/wp-content/uploads/2025/02/supplier-bage.png"
                            alt="partner-logo">
                    </a>
                </div>
                <div class="footer-content">
                    <div class="footer-links-column">
                        <div class="footer-links-column-title">
                            Go to
                        </div>
                        <a href="https://membersmart.ai/blog/" class="footer-link-item">
                            Blog
                        </a>
                        <a href="https://membersmart.ai/cases/" class="footer-link-item">
                            Customer Stories
                        </a>
                        <a href="https://membersmart.ai/advanced-communities/" class="footer-link-item">
                            About Us
                        </a>
                        <a href="https://membersmart.ai/faq/" class="footer-link-item">
                            FAQ
                        </a>
                    </div>
                    <div class="footer-links-column">
                        <div class="footer-links-column-title">
                            Location
                        </div>
                        <p class="footer-link-item">
                            30 Churchill Place, Canary Wharf, London E14 5RE, UK
                        </p>
                        <p class="footer-link-item">
                            SOMA 2, 156 2nd Street, San Francisco, CA 94105, USA
                        </p>
                    </div>
                    <div class="footer-links-column">
                        <div class="footer-links-column-title">
                            Contact
                        </div>
                        <a href="mailto:sales@advancedcommunities.com"
                            class="footer-link-item">sales@advancedcommunities.com</a>
                        <a href="tel:18105158345" class="footer-link-item" data-wpel-link="internal">North America: +1
                            810 515 8345</a>
                        <a href="tel:442030510075" class="footer-link-item" data-wpel-link="internal">Emea: +44 20 3051
                            0075</a>
                        <button id="lets-chat-form-btn" class="ms-btn ms-brand-btn">Let's Chat!</button>
                        <div id="lets-chat-form" style="display: none;">
                            <?= do_shortcode('[contact-form-7 id="e74a398" title="Let\'s Chat Footer Form"]') ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="footer-wrapper-bottom">
                <div class="footer-social-links-wrapper">
                    <a href="https://www.linkedin.com/company/advanced-communities/" target="_blank"
                        class="social-icon-link">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/Footer/Linkedin.svg"
                            class="social-icon" alt="social-icon">
                    </a>
                    <a href="https://www.youtube.com/channel/UCFkGhVgVSaPSniFZmPDTdEQ" target="_blank"
                        class="social-icon-link">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/Footer/youtube.svg"
                            class="social-icon" alt="social-icon">
                    </a>
                </div>

                <div class="footer-copyright-wrapper">
                    <div class="footer-copyright-text">
                        @2025 AC MemberSmart Copyright
                    </div>
                    <a href="https://membersmart.ai/equality-diversity-and-human-rights-policy/" target="_blank" class="footer-copyright-link">
                        Equality, Diversity and Human Rights Policy
                    </a>
                    <a href="https://membersmart.ai/privacy-policy/" target="_blank" class="footer-copyright-link">
                        Privacy Policy
                    </a>
                </div>
            </div>
        </div>
    </div> -->
</footer>

<!-- Webinar popup -->
<!-- Comment temporary -->
<!-- <div id="webinar-popup" class="webinar-popup-hidden">
    <div class="webinar-popup-header-title">
        webinar
    </div>
    <div class="webinar-popup-title">
        From Manual to Automated: How Salesforce Modernizes Nonprofit Volunteer Programs
    </div>
    <div class="webinar-popup-subtitle">
        See how nonprofits use Salesforce to automate tasks, engage volunteers, and simplify operations with tools like Experience Cloud, V4S, and AC Events Enterprise.
    </div>
    <div class="webinar-popup-date">
        Fri, Jul 11, 2025 at 12:00 PM EDT
    </div>
    <a href="https://brenv.my.site.com/s/event/a0mN200000PXjUbIAL/from-manual-to-automated-how-salesforce-modernizes-nonprofit-volunteer-programs?utm_source=membersmart&utm_medium=pop-up&utm_campaign=volunteer-webinar" class="ms-btn ms-brand-btn" target="_blank">Register Now!</a>
</div> -->

<!-- Ebooks popup forms -->
<div id="ebook-form-smarter-member-engagement" style="display: none;">
    <?= do_shortcode('[contact-form-7 id="1035" title="Ebook popup contact form - How Associations Win with AI + Salesforce"]') ?>
</div>
<div id="ebook-form-alternative-sources-revenue" style="display: none;">
    <?= do_shortcode('[contact-form-7 id="1036" title="Ebook popup contact form - Alternative Sources of Revenue for Associations"]') ?>
</div>

<?php wp_footer(); ?>

</body>

</html>