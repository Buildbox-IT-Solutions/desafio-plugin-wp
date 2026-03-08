<?php
/*
Plugin Name: BX Like System
Description: Sistema de Like e Dislike para posts
Version: 1.0
Author: Leonardo Moura Rangel
*/

if (!defined('ABSPATH')) {
    exit;
}

add_action('wp_enqueue_scripts', function () {

    wp_enqueue_script(
        'bx-vote-js',
        plugin_dir_url(__FILE__) . 'assets/js/vote.js',
        ['jquery'],
        '1.0',
        true
    );

    wp_localize_script('bx-vote-js', 'bxVote', [
        'ajaxurl' => admin_url('admin-ajax.php')
    ]);

    wp_enqueue_style(
        'bx-vote-style',
        plugin_dir_url(__FILE__) . 'assets/css/style.css'
    );
});

add_filter('the_content', function ($content) {

    if (!is_single()) {
        return $content;
    }

    global $post;

    $likes = (int) get_post_meta($post->ID, 'bx_likes', true);
    $dislikes = (int) get_post_meta($post->ID, 'bx_dislikes', true);

    $html = "
    <div class='bx-vote' data-post='{$post->ID}'>
        <button class='bx-like'>👍 <span>{$likes}</span></button>
        <button class='bx-dislike'>👎 <span>{$dislikes}</span></button>
    </div>
    ";

    return $content . $html;
});

add_action('wp_ajax_bx_vote', 'bx_vote');
add_action('wp_ajax_nopriv_bx_vote', 'bx_vote');

function bx_vote() {

    $post_id = intval($_POST['post']);
    $type = sanitize_text_field($_POST['type']);

    if ($type === 'like') {

        $likes = (int) get_post_meta($post_id, 'bx_likes', true);
        $likes++;

        update_post_meta($post_id, 'bx_likes', $likes);

        wp_send_json([
            'likes' => $likes
        ]);
    }

    if ($type === 'dislike') {

        $dislikes = (int) get_post_meta($post_id, 'bx_dislikes', true);
        $dislikes++;

        update_post_meta($post_id, 'bx_dislikes', $dislikes);

        wp_send_json([
            'dislikes' => $dislikes
        ]);
    }

    wp_die();
}

add_action('init', function () {

    wp_register_script(
        'bx-ranking-block',
        plugin_dir_url(__FILE__) . 'block.js',
        ['wp-blocks', 'wp-element', 'wp-editor'],
        '1.0'
    );

    register_block_type('bx/ranking', [
        'editor_script' => 'bx-ranking-block',
        'render_callback' => 'bx_render_ranking'
    ]);
});

function bx_render_ranking() {

    $query = new WP_Query([
        'post_type' => 'post',
        'meta_key' => 'bx_likes',
        'orderby' => 'meta_value_num',
        'order' => 'DESC',
        'posts_per_page' => 5
    ]);

    if (!$query->have_posts()) {
        return "<p>No votes yet.</p>";
    }

    $output = "<ul class='bx-ranking'>";

    while ($query->have_posts()) {
        $query->the_post();

        $likes = (int) get_post_meta(get_the_ID(), 'bx_likes', true);

        $output .= "<li>" . get_the_title() . " ({$likes} 👍)</li>";
    }

    $output .= "</ul>";

    wp_reset_postdata();

    return $output;
}