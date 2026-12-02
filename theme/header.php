<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#contenuto"><?php esc_html_e('Vai al contenuto', 'tagliate'); ?></a>
<header class="header">
    <div class="wrap header-inner">
        <a class="brand" href="<?php echo esc_url(home_url('/')); ?>">
            <img class="brand-logo" src="<?php echo esc_url(get_theme_file_uri('association-logo.svg')); ?>" width="960" height="960" alt="">
            <span>Tagliate<br>Senza Frontiere<span class="odv"> ODV</span></span>
        </a>
        <nav id="site-nav" aria-label="<?php esc_attr_e('Sezioni del sito', 'tagliate'); ?>">
            <?php
            foreach (tsf_sections() as $slug => [$label]) :
                $path = tsf_section_paths()[$slug] ?? $slug;
                $current = (is_category($slug) || is_page($path) || is_page($slug)) ? 'page' : (is_singular('post') && has_category($slug) ? 'location' : '');
                ?>
                <a class="section-link <?php echo esc_attr($slug); ?>" href="<?php echo esc_url(tsf_section_url($slug)); ?>" <?php if ($current) echo 'aria-current="' . esc_attr($current) . '"'; ?>>
                    <?php if ($slug === 'to-play') : ?>
                        <span class="nav-wordmark">
                            <img src="<?php echo esc_url(get_theme_file_uri('to-play-wordmark.svg')); ?>" width="590" height="314" alt="<?php echo esc_attr($label); ?>">
                        </span>
                    <?php elseif ($slug === 'festival') : ?>
                        <span class="nav-wordmark festival-wordmark">
                            <img src="<?php echo esc_url(get_theme_file_uri('festival-wordmark.svg')); ?>" width="921" height="479" alt="<?php echo esc_attr($label); ?>">
                        </span>
                    <?php else : ?>
                        <span aria-hidden="true" class="section-icon"></span>
                        <span><?php echo esc_html($label); ?></span>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>
        </nav>
        <?php $contact_page = get_page_by_path('contatti'); ?>
        <?php if ($contact_page && $contact_page->post_status === 'publish') : ?>
        <a class="contact" href="<?php echo esc_url(get_permalink($contact_page)); ?>" <?php if (is_page('contatti')) echo 'aria-current="page"'; ?>><?php esc_html_e('Contatti', 'tagliate'); ?></a>
        <?php endif; ?>
    </div>
</header>
