<?php
/**
 * The template for displaying all single pages.
 *
 * @package Tagliate
 */

get_header();
?>
<main class="wrap inner" id="contenuto">
    <?php while (have_posts()) : the_post(); ?>
        <?php
        $slug = get_post_field('post_name', get_the_ID());
        $category = match ($slug) {
            'toplay', 'to-play' => 'to-play',
            'associazione' => 'associazione',
            'festival' => 'festival',
            'erasmus' => 'erasmus',
            default => null,
        };
        $section = $category ? (tsf_sections()[$category] ?? null) : null;
        ?>
        <?php if ($section) : ?>
            <?php
            $uses_full_section = has_block('core/columns', get_post())
                && str_contains(get_post()->post_content, 'section-head');
            ?>
            <?php if ($uses_full_section) : ?>
                <div class="page-entry">
                    <?php the_content(); ?>
                </div>
                <?php if ($category !== 'erasmus') tsf_social_links($category); ?>
            <?php else : ?>
                <?php [$section_intro, $section_body] = tsf_split_section_content(get_post()); ?>
                <header class="section-head">
                    <div>
                        <p class="eyebrow"><?php echo esc_html($section[0]); ?></p>
                        <?php echo $section_intro; ?>
                        <?php if ($category !== 'erasmus') tsf_social_links($category); ?>
                    </div>
                    <?php
                    if (has_post_thumbnail()) {
                        the_post_thumbnail('large');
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
        <?php else : ?>
            <article <?php post_class('page-entry'); ?>>
                <h1><?php the_title(); ?></h1>
                <?php the_content(); ?>
                <?php wp_link_pages(); ?>
            </article>
        <?php endif; ?>
    <?php endwhile; ?>
</main>
<?php
get_footer();
