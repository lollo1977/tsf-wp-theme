<?php get_header(); ?>
<main class="wrap inner" id="contenuto">
    <?php if (is_404()) : ?>
        <h1><?php esc_html_e('Pagina non trovata', 'tagliate'); ?></h1><p><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Torna alla home', 'tagliate'); ?></a></p>
    <?php endif; ?>
    <?php if (is_singular()) : ?>
        <?php while (have_posts()) : the_post(); ?>
            <article <?php post_class('story'); ?>>
                <?php the_category(' · '); ?>
                <h1><?php the_title(); ?></h1>
                <?php
                ob_start();
                the_content();
                $content = ob_get_clean();
                if (is_single() && !post_password_required() && preg_match('~^\s*<p\b[^>]*>.*?</p>~is', $content, $lead)) {
                    echo '<div class="story-lead">' . $lead[0] . '</div>';
                    $content = substr($content, strlen($lead[0]));
                }
                if (has_post_thumbnail()) : the_post_thumbnail('large'); else :
                    $terms = get_the_category();
                    $slug = $terms[0]->slug ?? '';
                    if (isset(tsf_sections()[$slug])) tsf_photo($slug, 'story-image');
                endif; ?>
                <?php echo $content; ?>
                <?php wp_link_pages(); ?>
            </article>
        <?php endwhile; ?>
    <?php elseif (have_posts()) : ?>
        <div class="grid stories">
            <?php while (have_posts()) : the_post(); ?>
                <article class="card"><a href="<?php the_permalink(); ?>">
                    <?php if (has_post_thumbnail()) : the_post_thumbnail('medium_large', ['class' => 'card-image']); endif; ?>
                    <div class="card-text"><h3><?php the_title(); ?></h3><?php the_excerpt(); ?></div>
                </a></article>
            <?php endwhile; ?>
        </div>
        <?php the_posts_pagination(); ?>
    <?php elseif (!is_404()) : ?>
        <p><?php esc_html_e('Gli articoli saranno pubblicati qui.', 'tagliate'); ?></p>
    <?php endif; ?>
</main>
<?php get_footer(); ?>
