<?php
if (!defined('WP_CLI') || !WP_CLI) {
    exit;
}

if (get_option('tsf_dev_seed_pages_v1')) {
    WP_CLI::success('Development content already initialized.');
    return;
}

function tsf_read_seed($name) {
    $source = file_get_contents(__DIR__ . "/seed/$name.jsonc");
    // Match quoted strings first to preserve URLs and comment markers in content.
    $json = preg_replace('~"(?:\\\\.|[^"\\\\])*"(*SKIP)(*F)|//[^\r\n]*|/\*.*?\*/~s', ' ', $source);
    return json_decode($json, true, 512, JSON_THROW_ON_ERROR);
}

function tsf_seed_result($result) {
    if (is_wp_error($result)) {
        WP_CLI::error($result->get_error_message());
    }
    return $result;
}

$terms = [];
foreach (tsf_read_seed('categories') as $category) {
    $slug = $category['slug'];
    $term = get_category_by_slug($slug);
    $terms[$slug] = $term ? $term->term_id : tsf_seed_result(wp_insert_term($category['name'], 'category', $category))['term_id'];
}

require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

foreach (array_merge(tsf_read_seed('posts'), tsf_read_seed('pages')) as $row) {
    $post = get_page_by_path($row['post_name'], OBJECT, $row['post_type']);
    if ($post && !get_post_meta($post->ID, '_tsf_dev_seed', true)) {
        continue;
    }
    $photo = $row['photo'] ?? null;
    if (!$post) {
        $row['post_category'] = array_map(static fn($slug) => $terms[$slug], $row['categories']);
        $row['meta_input'] = ['_tsf_dev_seed' => 1, 'tsf_periodo' => $row['period']];
        unset($row['categories'], $row['photo'], $row['period']);
        $id = tsf_seed_result(wp_insert_post(wp_slash($row), true));
    } else {
        $id = $post->ID;
        if (get_post_meta($id, '_tsf_dev_seed', true) && empty($post->post_content) && !empty($row['post_content'])) {
            wp_update_post(['ID' => $id, 'post_content' => $row['post_content']]);
        }
    }
    if ($photo && !has_post_thumbnail($id)) {
        $file = $photo['file'];
        $source = isset($photo['theme_asset']) ? get_theme_file_path($photo['theme_asset']) : __DIR__ . '/seed/media/' . $file;
        $temp = wp_tempnam($file);
        if (!$temp || !copy($source, $temp)) {
            WP_CLI::error("Could not copy $file.");
        }
        $attachment = tsf_seed_result(media_handle_sideload(['name' => $file, 'tmp_name' => $temp], $id, $photo['title']));
        update_post_meta($attachment, '_wp_attachment_image_alt', wp_slash($photo['alt']));
        if (!set_post_thumbnail($id, $attachment)) {
            WP_CLI::error("Could not assign $file as the featured image.");
        }
    }
}
update_option('tsf_dev_seed_complete', 1);
update_option('tsf_dev_seed_pages_v1', 1);
WP_CLI::success('Development content imported.');
