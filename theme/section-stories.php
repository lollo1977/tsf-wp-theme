<?php
/**
 * Template part for rendering stories in section archives and pages.
 *
 * @package Tagliate
 */

$category = get_query_var('tsf_stories_category') ?: (get_queried_object()->slug ?? '');
if ($category === 'toplay') {
    $category = 'to-play';
}
if (!$category || !in_array($category, ['associazione', 'to-play', 'festival', 'erasmus'], true)) {
    return;
}

if (is_category() && get_queried_object()->slug === $category) {
    global $wp_query;
    $stories = $wp_query->posts;
} else {
    $stories = get_posts([
        'category_name' => $category,
        'posts_per_page' => 50,
        'orderby' => ['menu_order' => 'ASC', 'date' => 'DESC', 'ID' => 'DESC'],
    ]);
}

$headings = [
    'associazione' => __('La nostra storia', 'tagliate'),
    'to-play' => __('Come nasce To Play', 'tagliate'),
    'festival' => __('Giochi e comunità', 'tagliate'),
    'erasmus' => __('Progetti e racconti', 'tagliate'),
];
$groups = $category === 'festival' ? [__('Le edizioni', 'tagliate') => []] : [];
$groups[$headings[$category]] = [];
foreach ($stories as $story) {
    $period = get_post_meta($story->ID, 'tsf_periodo', true);
    $heading = $category === 'festival' && $period ? __('Le edizioni', 'tagliate') : $headings[$category];
    $groups[$heading][] = [$story, $period];
}
?>
<?php foreach ($groups as $heading => $group_stories) : ?>
    <?php if (!$group_stories) continue; ?>
    <section class="story-group">
        <h2><?php echo esc_html($heading); ?></h2>
        <div class="grid stories">
            <?php foreach ($group_stories as [$story, $period]) : ?>
                <article class="card story-<?php echo esc_attr($story->post_name); ?>">
                    <a href="<?php echo esc_url(get_permalink($story)); ?>">
                        <?php echo get_the_post_thumbnail($story, 'medium_large', ['class' => 'card-image']); ?>
                        <div class="card-text">
                            <?php if ($period) : ?><p class="eyebrow"><?php echo esc_html($period); ?></p><?php endif; ?>
                            <h3><?php echo esc_html(get_the_title($story)); ?></h3>
                            <p><?php echo esc_html(wp_trim_words(wp_strip_all_tags(get_the_excerpt($story)), 26, '…')); ?></p>
                        </div>
                    </a>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
<?php endforeach; ?>
<?php if (empty($stories)) : ?>
    <p><?php esc_html_e('Gli articoli saranno pubblicati qui.', 'tagliate'); ?></p>
<?php endif; ?>
