<?php get_header(); ?>
<main class="wrap inner contact-page" id="contenuto">
    <?php while (have_posts()) : the_post(); ?>
        <h1><?php the_title(); ?></h1>
        <div class="page-entry">
            <?php the_content(); ?>
        </div>
        <?php wp_link_pages(); ?>
        <?php if (!str_contains(get_post()->post_content, 'contact-details')) : ?>
            <?php get_template_part('contact-details'); ?>
        <?php endif; ?>
    <?php endwhile; ?>
</main>
<?php get_footer(); ?>
