<?php
    $team_section_title = get_field('team_section_title');
    $team_members = get_field('team_members');
?>

<div class="our-team-section ms-page-section">
    <div class="ms-container">
        <?php if ($team_section_title): ?>
            <div class="ms-page-title">
                <?php echo esc_html($team_section_title); ?>
            </div>
        <?php endif; ?>

        <?php if ($team_members): ?>
            <div class="our-team-wrapper">
                <?php foreach ($team_members as $member): ?>
                    <div class="our-team-tile">
                        <?php if (!empty($member['member_photo'])): ?>
                            <img src="<?php echo esc_url($member['member_photo']['url']); ?>" class="member-photo" alt="<?php echo esc_attr($member['member_name']); ?>">
                        <?php endif; ?>
                        
                        <?php if (!empty($member['member_name'])): ?>
                            <div class="member-name">
                                <?php echo esc_html($member['member_name']); ?>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($member['member_position'])): ?>
                            <div class="member-position">
                                <?php echo esc_html($member['member_position']); ?>
                            </div>
                        <?php endif; ?>

                        <div class="our-team-tile-footer">
                            <?php if (!empty($member['social_link'])): ?>
                                <div class="member-social-links-wrapper">
                                    <a href="<?php echo esc_url($member['social_link']); ?>" target="_blank" rel="noopener noreferrer" class="member-social-links">
                                        <img src="https://membersmart.ai/wp-content/uploads/2025/03/Linkedin.svg" class="social-icon" alt="LinkedIn">
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
