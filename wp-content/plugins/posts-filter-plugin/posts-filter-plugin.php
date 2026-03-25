<?php
/**
 * Plugin Name: Posts Filter Plugin
 */

if (!defined('ABSPATH')) exit;

// ↓↓↓ ВОТ ЗДЕСЬ ВСТАВЛЯЕШЬ ФУНКЦИЮ

function posts_filter_shortcode($atts) {

    $atts = shortcode_atts([
        'from' => '',
        'to' => ''
    ], $atts);

    $args = [
        'post_type' => 'post',
        'posts_per_page' => -1,
    ];

    if (!empty($atts['from']) && !empty($atts['to'])) {
        $args['date_query'] = [
            [
                'after' => $atts['from'],
                'before' => $atts['to'],
                'inclusive' => true
            ]
        ];
    }

    $query = new WP_Query($args);

    ob_start();

    if (!$query->have_posts()) {
        echo '<p>No posts found</p>';
        return ob_get_clean();
    }

    echo '<div class="posts-grid">';

    while ($query->have_posts()) {
        $query->the_post();

        echo '<div class="post-card"
        data-title="' . esc_attr(get_the_title()) . '"
        data-date="' . esc_attr(get_the_date('d.m.Y')) . '"
        data-image="' . esc_url(get_the_post_thumbnail_url(get_the_ID(), 'large')) . '"
        data-excerpt="' . esc_attr(get_the_excerpt()) . '"
        data-link="' . esc_url(get_permalink()) . '">';

        echo get_the_post_thumbnail(get_the_ID(), 'medium');
        echo '<h3>' . get_the_title() . '</h3>';
        echo '<p>' . get_the_date('d.m.Y') . '</p>';

        echo '</div>';
    }

    echo '</div>';

    wp_reset_postdata();

    echo '
        <div id="post-modal" class="modal hidden">
        <div class="modal-content">
            <span class="modal-close">&times;</span>
            <img class="modal-image" src="" alt="">
            <h2 class="modal-title"></h2>
            <p class="modal-excerpt"></p>
            <a class="modal-link" href="#">Read more</a>
        </div>
        </div>
        ';

    return ob_get_clean();
}

add_shortcode('my_posts', 'posts_filter_shortcode');

// подключение css
function posts_filter_enqueue_assets() {

    wp_enqueue_script(
        'posts-filter-bundle',
        plugin_dir_url(__FILE__) . 'assets/dist/bundle.js',
        [],
        '1.0',
        true
    );
}

add_action('wp_enqueue_scripts', 'posts_filter_enqueue_assets');