<?php
/*
Template Name: Ebook Download Template
*/
?>

<?php get_header();?>

<?php get_template_part('template-parts/section','content');?>

<div class="explore-ms-section ms-page-section">
    <div class="ms-container">
        <div class="ms-page-title explore-ms-section-title-mobile">
            What Can AI Really Do for Your Association?
        </div>
        <div class="explore-ms-wrapper">
            <div class="explore-ms-content">
                <div class="ms-page-title explore-ms-section-title-desktop">
                    What Can AI Really Do for Your Association?
                </div>
                <div class="explore-ms-content-description">
                    <p>Find out in this must-read eBook for association leaders, Salesforce admins, and membership professionals.</p> </br>
                    <p>If you're running an association and want to improve how members engage, renew, and self-serve — this guide is for you.</p>
                    <p>You'll learn how to use AI inside Salesforce to reduce admin, boost engagement, and help members help themselves — all within your Salesforce portal. </p> </br>
                    <p><b>What’s in it for you?</b></p>
                    <ul class="ebook-template-list">
                        <li>See real AI use cases already working for associations</li>
                        <li>Learn how to deflect support tickets and simplify renewals</li>
                        <li>Discover how to deliver faster, more personalized service</li>
                        <li>Understand what AI can do (and what’s just hype)</li>
                    </ul></br>
                    <p><b>Get your free copy!</b></p>
                    <p>Fill out the form below to download the eBook and learn how to put AI to work for your members — and your team.</p>
                </div>
            </div>
            <img class="explore-ms-image" src="https://membersmart.ai/wp-content/uploads/2025/05/smarter-member-engagement.png" alt="smarter-member-engagement-img">
        </div>
    </div>
</div>
<div>
    <?= do_shortcode('[contact-form-7 id="6561e13" title="Smarter Member Engagement Form"]') ?>
</div>

<?php get_footer();?>