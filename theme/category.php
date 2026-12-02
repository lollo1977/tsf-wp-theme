<?php
/**
 * The template for displaying category pages.
 *
 * @package Tagliate
 */

$category = get_queried_object()->slug;
$section = tsf_sections()[$category] ?? null;
if (!$section) {
    require __DIR__ . '/index.php';
    return;
}

get_header();

$path = tsf_section_paths()[$category] ?? $category;
$section_page = get_page_by_path($path) ?: get_page_by_path($category);
$has_custom_page = $section_page && trim($section_page->post_content) !== '';
$uses_full_section = $has_custom_page && has_block('core/columns', $section_page)
    && str_contains($section_page->post_content, 'section-head');
?>
<main class="wrap inner" id="contenuto">
    <?php if ($uses_full_section) : ?>
        <div class="page-entry">
            <?php echo apply_filters('the_content', $section_page->post_content); ?>
        </div>
        <?php if ($category !== 'erasmus') tsf_social_links($category); ?>
    <?php else : ?>
        <?php [$section_intro, $section_body] = $has_custom_page ? tsf_split_section_content($section_page) : ['', '']; ?>
        <header class="section-head">
            <div>
                <p class="eyebrow"><?php echo esc_html($section[0]); ?></p>
                <?php if ($has_custom_page && trim($section_intro) !== '') : ?>
                    <?php echo $section_intro; ?>
                <?php else : ?>
                    <h1><?php echo nl2br(esc_html($section[1]), false); ?></h1>
                    <p><?php echo esc_html(wp_strip_all_tags(category_description()) ?: $section[2]); ?></p>
                    <?php if ($category === 'to-play') : ?>
                        <p>Lo spazio accoglie chi vuole studiare, lavorare insieme o organizzare attività con altre persone del paese.</p>
                    <?php elseif ($category === 'festival') : ?>
                        <p class="festival-info"><strong><?php esc_html_e('Dove si svolge', 'tagliate'); ?></strong><br><a class="map-link" href="https://www.google.com/maps/search/?api=1&amp;query=Campo+Sportivo+Valleggia%2C+Via+San+Pietro+25%2C+Quiliano">Campo sportivo di Valleggia, Via San Pietro 25</a></p>
                    <?php endif; ?>
                <?php endif; ?>
                <?php if ($category !== 'erasmus') tsf_social_links($category); ?>
            </div>
            <?php
            if ($section_page && has_post_thumbnail($section_page)) {
                echo get_the_post_thumbnail($section_page, 'large');
            } else {
                tsf_photo($category);
            }
            ?>
        </header>
        <?php if (trim($section_body) !== '') : ?>
            <div class="page-entry section-body">
                <?php echo $section_body; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
    <?php tsf_render_section_stories($category); ?>
    <?php the_posts_pagination(); ?>
</main>
<?php get_footer(); ?>
