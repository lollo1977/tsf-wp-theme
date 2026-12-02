<?php
/**
 * The template for displaying the front page.
 *
 * @package Tagliate
 */

get_header();
$front_post = is_page() ? get_queried_object() : null;
$has_custom_front = $front_post && trim($front_post->post_content) !== '';
$uses_full_blocks = $has_custom_front && (
    has_block('core/columns', $front_post)
    || has_block('core/group', $front_post)
    || str_contains($front_post->post_content, 'explore')
);
?>
<main id="contenuto">
    <?php if ($uses_full_blocks) : ?>
        <?php while (have_posts()) : the_post(); ?>
            <div class="page-entry front-page-content">
                <?php the_content(); ?>
            </div>
        <?php endwhile; ?>
    <?php else : ?>
        <?php
        [$hero_intro, $front_extra] = $front_post ? tsf_split_section_content($front_post) : ['', ''];
        ?>
        <section class="hero wrap">
            <div class="hero-text">
                <p class="eyebrow"><span class="pin" aria-hidden="true"></span> Valleggia · Quiliano</p>
                <?php if (trim($hero_intro) !== '') : ?>
                    <?php echo $hero_intro; ?>
                <?php else : ?>
                    <h1>Giocare fa <em>comunità.</em></h1>
                    <p>A Valleggia facciamo incontrare generazioni diverse attraverso il gioco e il volontariato.</p>
                    <a class="button" href="#esplora"><?php esc_html_e('Esplora il sito', 'tagliate'); ?></a>
                <?php endif; ?>
            </div>
            <figure class="hero-image">
                <?php
                if ($front_post && has_post_thumbnail($front_post)) {
                    echo get_the_post_thumbnail($front_post, 'large');
                } else {
                    tsf_photo('festival');
                }
                ?>
                <figcaption><span aria-hidden="true">✳</span> Festival dei Giochi Antichi e di Strada</figcaption>
            </figure>
        </section>
        <?php if (trim($front_extra) !== '') : ?>
            <div class="wrap page-entry front-page-content">
                <?php echo $front_extra; ?>
            </div>
        <?php endif; ?>
        <section class="explore" id="esplora">
            <div class="wrap">
                <h2><?php esc_html_e('Attività e progetti', 'tagliate'); ?></h2>
                <div class="grid">
                    <?php foreach (tsf_sections() as $slug => [$label, , , , , $summary]) : ?>
                        <article class="card <?php echo esc_attr($slug); ?>">
                            <a href="<?php echo esc_url(tsf_section_url($slug)); ?>">
                                <?php tsf_photo($slug, 'card-image'); ?>
                                <div class="card-text">
                                    <h3><?php echo esc_html($label); ?></h3>
                                    <p><?php echo esc_html($summary); ?></p>
                                </div>
                            </a>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>
</main>
<?php get_footer(); ?>
