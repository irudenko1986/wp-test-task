<?php
/*
Template Name: MS Page
*/
?>

<?php get_header();?>

<div class="ms-page-hero-banner ms-page-wrapper">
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

    <img src="https://membersmart.ai/wp-content/uploads/2025/03/ms-page-logo.svg" 
             alt="ms-logo" 
             class="hero-banner-logo">

    <div class="ms-page-hero-banner-title">
        AC MemberSmart
    </div>

</div>



<section>
    <div class="posts-content-container">
        <div class="post-content">
            <?php the_content(); ?>
        </div>
    </div>
</section>

<!-- SLIDER -->
<div class="slider-section ms-page-section">
    <div class="ms-container">
        <div class="slider-container">
            <div class="slider">
                <div class="slide-item">
                    <div class="slide-item-title">Geneva Graduate Institute</div>
                    <div class="slide-item-image">
                        <img src="https://membersmart.ai/wp-content/uploads/2025/03/GGI.png" alt="slide-image">
                    </div>
                    <div class="slide-item-description">   As Geneva Graduate Institute wanted to implement a solution that would create a shared digital space for its alumni     community, it reached out to Advanced Communities. Check out this case study and find out how the AC team designed a user-friendly space, where alumni can connect, share experience and knowledge, collaborate on projects, and have access to educational resources.
                    </div>
                    <div class="slide-item-footer">
                        <div class="slide-item-footer-logo">
                            <img src="https://membersmart.ai/wp-content/uploads/2025/03/GGI-1.svg" alt="logo">
                        </div>
                        <a href="https://membersmart.ai/cases/geneva-graduate-institute/" class="ms-btn ms-brand-btn">See Full Story</a>
                    </div>
                </div>
                <div class="slide-item">
                    <div class="slide-item-title">The Architectural Woodwork Institute (AWI)</div>
                    <div class="slide-item-image">
                        <img src="https://membersmart.ai/wp-content/uploads/2025/03/AWI-1.png" alt="slide-image">
                    </div>
                    <div class="slide-item-description">AWI requested that Advanced Communities develop a member portal that provides members with easy access to educational materials and events, facilitates networking, establishes a custom sign-up process, and delivers membership offers based on subscription type. Check out how it turned out.</div>
                    <div class="slide-item-footer">
                        <div class="slide-item-footer-logo">
                            <img src="https://membersmart.ai/wp-content/uploads/2025/03/AWI-2.svg" alt="logo">
                        </div>
                        <a href="https://membersmart.ai/cases/the-architectural-woodwork-institute-awi/" class="ms-btn ms-brand-btn">See Full Story</a>
                    </div>
                </div>
                 <div class="slide-item">
                    <div class="slide-item-title">CDC Foundation</div>
                    <div class="slide-item-image">
                        <img src="https://membersmart.ai/wp-content/uploads/2025/03/CDCF.png" alt="slide-image">
                    </div>
                    <div class="slide-item-description">See how Advanced Communities designed a sleek and user-friendly alumni portal on Experience Cloud from scratch for the CDC Foundation - an independent nonprofit organization, promoting public health. The solution involved AC MemberSmart - the most effective association management platform - with all its major functionalities, such as a member directory, job board, event management, and more. 
                    </div>
                    <div class="slide-item-footer">
                        <div class="slide-item-footer-logo">
                            <img src="https://membersmart.ai/wp-content/uploads/2025/03/CDCF-2.svg" alt="logo">
                        </div>
                        <a href="https://membersmart.ai/cases/cdc-foundation-eis-alumni-association/" class="ms-btn ms-brand-btn">See Full Story</a>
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