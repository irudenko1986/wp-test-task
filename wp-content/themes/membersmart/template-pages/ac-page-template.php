<?php
/*
Template Name: AC Page
*/
?>

<?php get_header();?>

<div class="internal-page-hero-banner ac-page-wrapper">
    <div class="breadcrubms-wrapper">
        <a href="<?php echo home_url(); ?>" class="breadcrumbs-home-link">Home</a>

        <?php if (is_singular('post')): ?>
            <?php
            $category = get_the_category();
            if (!empty($category)) {
                $category_link = get_category_link($category[0]->term_id);
                echo '<a href="' . esc_url($category_link) . '" class="breadcrumbs-active-link">' . esc_html($category[0]->name) . '</a>';
            }
            ?>
        <?php elseif (is_singular('page') && !is_front_page()): ?>
            <span class="breadcrumbs-last-link"><?php echo get_the_title(); ?></span>
        <?php elseif (is_archive()): ?>
            <span class="breadcrumbs-last-link"><?php the_archive_title(); ?></span>
        <?php elseif (is_404()): ?>
            <span class="breadcrumbs-last-link">Page Not Found</span>
        <?php endif; ?>
    </div>

    <img src="https://membersmart.ai/wp-content/uploads/2025/03/ac-logo.svg" 
             alt="ms-logo" 
             class="hero-banner-logo">

    <div class="internal-page-hero-banner-title">
        <h1>Advanced Communities</h1>
    </div>

    <a href="https://advancedcommunities.com/" class="ms-btn ms-brand-btn">Visit the Website</a>
</div>


<?php get_template_part('template-parts/section','content');?>





<!-- SLIDER -->
<div class="slider-section ms-page-section">
    <div class="ms-container">
        <div class="slider-container">
            <div class="slider">
                <div class="slide-item">
                    <div class="slide-item-title">The Canadian Cancer Society</div>
                    <div class="slide-item-image">
                        <img src="https://membersmart.ai/wp-content/uploads/2025/03/CCSmockup.svg" alt="slide-image">
                    </div>
                    <div class="slide-item-description">Explore how Advanced Communities helped the Canadian Cancer Society unite members through a dedicated platform for connection and information, allowing community members to participate in conversations, engage in shared activities, and join private groups—all with either a fully French or fully English experience.</div>
                    <div class="slide-item-footer">
                        <div class="slide-item-footer-logo">
                            <img src="https://membersmart.ai/wp-content/uploads/2025/03/CCS.svg" alt="logo">
                        </div>
                        <a href="https://advancedcommunities.com/success-story/the-canadian-cancer-society/" class="ms-btn ms-brand-btn" target="_blank">See Full Story</a>
                    </div>
                </div>
                <div class="slide-item">
                    <div class="slide-item-title">Dress for Success Oregon (DFSO)</div>
                    <div class="slide-item-image">
                        <img src="https://membersmart.ai/wp-content/uploads/2025/03/DFSOmockup.svg" alt="slide-image">
                    </div>
                    <div class="slide-item-description">Robust automations, full customization, and instant notifications — the AC team has made it possible for DFSO. learn how we helped DFSO reach 25% fewer manual tasks, 95% volunteer satisfaction rate, 75-100 automated volunteer shifts, and a 20% increase in volunteer engagement within the first three months.</div>
                    <div class="slide-item-footer">
                        <div class="slide-item-footer-logo">
                            <img src="https://membersmart.ai/wp-content/uploads/2025/03/DFSO.svg" alt="logo">
                        </div>
                        <a href="https://advancedcommunities.com/success-story/dress-for-success-oregon-dfso/" class="ms-btn ms-brand-btn" target="_blank">See Full Story</a>
                    </div>
                </div>
                 <div class="slide-item">
                    <div class="slide-item-title">UNICEF and Ukrainian Professional Development</div>
                    <div class="slide-item-image">
                        <img src="https://membersmart.ai/wp-content/uploads/2025/03/UNICEFmockup.svg" alt="slide-image">
                    </div>
                    <div class="slide-item-description">Explore how UNICEF and Ukrainian Professional Development organized 2,500 events—including puppet shows, bubble-making sessions, board games, and drawing classes, as well as learning and child development activities—across 10 locations, involving over 200 volunteers during the first 7 months of using AC Events Enterprise.</div>
                    <div class="slide-item-footer">
                        <div class="slide-item-footer-logo">
                            <img src="https://membersmart.ai/wp-content/uploads/2025/03/UNICEF.svg" alt="logo">
                        </div>
                        <a href="https://advancedcommunities.com/success-story/unicef-and-ukrainian-professional-development/" class="ms-btn ms-brand-btn" target="_blank">See Full Story</a>
                    </div>
                </div>
                <div class="slide-item">
                    <div class="slide-item-title">The African American Alliance of CDFI CEOs</div>
                    <div class="slide-item-image">
                        <img src="https://membersmart.ai/wp-content/uploads/2025/03/AAAmockup.svg" alt="slide-image">
                    </div>
                    <div class="slide-item-description">Learn how AC created a user-friendly member portal where members can connect with other members and Alliance staff, apply for grants, seek assistance, ask questions, and stay up to date with current happenings at the Alliance and in the CDFI industry.</div>
                    <div class="slide-item-footer">
                        <div class="slide-item-footer-logo">
                            <img src="https://membersmart.ai/wp-content/uploads/2025/03/AAA.svg" alt="logo">
                        </div>
                        <a href="https://advancedcommunities.com/success-story/the-african-american-alliance-of-cdfi-ceos-the-alliance/" class="ms-btn ms-brand-btn" target="_blank">See Full Story</a>
                    </div>
                </div>
            </div>
            <div class="slider-item-button-container">
                <button class="slide-prev-btn ms-neutral-btn">
                    <img src="https://membersmart.ai/wp-content/uploads/2025/02/slider-arrow-left.svg" alt="arrow-icon">
                </button>
                <button class="slide-next-btn ms-neutral-btn">
                    <img src="https://membersmart.ai/wp-content/uploads/2025/02/slider-arrow-right.svg" alt="arrow-icon">
                </button>
            </div>
        </div>
        
    </div>
</div>
<?php get_footer();?>