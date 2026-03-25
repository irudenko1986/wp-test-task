<?php
    $title = get_field("video_block_title");
    $subtitle = get_field("video_block_description");
    $video_image = get_field("video_block_image");
    $video_link = get_field("video_block_link");
?>

<div class="homepage-video-ms-section ms-page-section">
    <div class="ms-container">
        <div class="video-block-wrapper">
            
            <?php if ($title || $subtitle) : ?>
            <div class="video-block-content">
                <?php if ($title) echo '<div class="ms-page-title">' . $title . '</div>' ?>
                <?php if ($subtitle) echo '<div class="video-block-content-description">' . $subtitle . '</div>' ?>
            </div>
            <?php endif; ?>

            <div class="video-wrapper">
                <?php if ($video_image) :
                echo '<picture>';
                echo '<source srcset="'. $video_image['url'] .'" media="(min-width: 993px)">';
                echo '<source srcset="'. $video_image['sizes']['medium_large'] .'" media="(min-width: 300px)">';
                echo '<img src="'. $video_image['url'] .'" alt="Video" class="video-wrapper-bg-image">';
                echo '</picture>'; 
                ?>
                <?php else : ?>
                <?php endif ?>
                <span class="video-play-button" data-modal-video="<?php echo $video_link ?>">
                    <img class="video-play-icon" src="https://membersmart.ai/wp-content/uploads/2025/02/play-circle-btn.svg" alt="play-btn-icon">
                </span>
            </div>
        </div>
    </div>
</div>

