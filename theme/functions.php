<?php
add_action('after_setup_theme', function () {
    load_theme_textdomain('tagliate', get_template_directory() . '/languages');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');
    add_theme_support('wp-block-styles');
    add_theme_support('editor-styles');
    add_editor_style('style.css');
});

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('tagliate', get_stylesheet_uri(), [], filemtime(__DIR__ . '/style.css'));
});

function tsf_sections() {
    return require __DIR__ . '/sections.php';
}

function tsf_section_paths() {
    return [
        'associazione' => 'associazione',
        'to-play' => 'toplay',
        'festival' => 'festival',
        'erasmus' => 'erasmus',
    ];
}

const TSF_TO_PLAY_PROJECT_STORY = 'uno-spazio-progettato-insieme';

add_filter('pre_post_link', function ($structure, $post) {
    if ($structure && $post->post_name === TSF_TO_PLAY_PROJECT_STORY) {
        return '/' . tsf_section_paths()['to-play'] . '/%postname%';
    }
    return $structure;
}, 10, 2);

// Reuse WordPress's post routes, including feeds, embeds and paginated content.
add_filter('post_rewrite_rules', function ($rules) {
    $path = tsf_section_paths()['to-play'];
    $slug = preg_quote(TSF_TO_PLAY_PROJECT_STORY, '#');
    $nested = [];
    foreach ($rules as $pattern => $query) {
        $nested[$path . '/(?=' . $slug . '(?:/|$))' . $pattern] = $query;
    }
    return $nested + $rules;
});

add_action('template_redirect', function () {
    global $wp;
    if ($wp->request !== TSF_TO_PLAY_PROJECT_STORY || !is_single(TSF_TO_PLAY_PROJECT_STORY)
        || is_preview() || !in_array($_SERVER['REQUEST_METHOD'], ['GET', 'HEAD'], true)) {
        return;
    }
    $query = wp_parse_url(wp_unslash($_SERVER['REQUEST_URI']), PHP_URL_QUERY);
    $url = get_permalink();
    wp_safe_redirect($query ? $url . '?' . $query : $url, 301);
    exit;
}, 9);

function tsf_hero_block_markup() {
    $img = esc_url(get_theme_file_uri('festival.jpg'));
    return '<!-- wp:columns {"className":"hero wrap"} -->
<div class="wp-block-columns hero wrap"><!-- wp:column {"className":"hero-text"} -->
<div class="wp-block-column hero-text"><!-- wp:paragraph {"className":"eyebrow"} -->
<p class="eyebrow">Valleggia · Quiliano</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Giocare fa <em>comunità.</em></h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>A Valleggia facciamo incontrare generazioni diverse attraverso il gioco e il volontariato.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#esplora">Esplora il sito</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"className":"hero-image"} -->
<figure class="wp-block-image hero-image"><img src="' . $img . '" alt="Festival dei Giochi Antichi e di Strada"/><figcaption class="wp-element-caption">Festival dei Giochi Antichi e di Strada</figcaption></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->';
}

function tsf_explore_block_markup() {
    $cards = '';
    foreach (tsf_sections() as $slug => [$label, , , $image, $alt, $summary]) {
        $path = tsf_section_paths()[$slug] ?? $slug;
        $url = esc_url(home_url('/' . $path . '/'));
        $img = esc_url(get_theme_file_uri($image));
        $cards .= '<!-- wp:column {"className":"card ' . esc_attr($slug) . '"} -->
<div class="wp-block-column card ' . esc_attr($slug) . '"><!-- wp:image {"className":"card-image"} -->
<figure class="wp-block-image card-image"><img src="' . $img . '" alt="' . esc_attr($alt) . '"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"card-text"} -->
<div class="wp-block-group card-text"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="' . $url . '">' . esc_html($label) . '</a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>' . esc_html($summary) . '</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->';
    }

    return '<!-- wp:group {"anchor":"esplora","className":"explore","layout":{"type":"default"}} -->
<div class="wp-block-group explore" id="esplora"><!-- wp:group {"className":"wrap","layout":{"type":"default"}} -->
<div class="wp-block-group wrap"><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Attività e progetti</h2>
<!-- /wp:heading -->

<!-- wp:columns {"className":"grid explore-grid"} -->
<div class="wp-block-columns grid explore-grid">' . $cards . '</div>
<!-- /wp:columns --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->';
}

function tsf_contact_details_block_markup() {
    return '<!-- wp:group {"className":"contact-details"} -->
<div class="wp-block-group contact-details"><!-- wp:group -->
<div class="wp-block-group"><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Scrivici</h2>
<!-- /wp:heading -->

<!-- wp:list {"className":"contact-email-list"} -->
<ul class="wp-block-list contact-email-list"><!-- wp:list-item -->
<li><strong>Informazioni generali e associazione</strong><br><a class="email-link" href="mailto:associazione@tagliatesenzafrontiere.it">associazione@tagliatesenzafrontiere.it</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Progetti e scambi Erasmus+</strong><br><a class="email-link" href="mailto:erasmus@tagliatesenzafrontiere.it">erasmus@tagliatesenzafrontiere.it</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Festival dei Giochi Antichi e di Strada</strong><br><a class="email-link" href="mailto:festival@tagliatesenzafrontiere.it">festival@tagliatesenzafrontiere.it</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Progetto Toplay</strong><br><a class="email-link" href="mailto:toplay@tagliatesenzafrontiere.it">toplay@tagliatesenzafrontiere.it</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Assistenza tecnica, sito web e domini</strong><br><a class="email-link" href="mailto:postmaster@tagliatesenzafrontiere.it">postmaster@tagliatesenzafrontiere.it</a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:group -->
<div class="wp-block-group"><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Dove siamo</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Tagliate Senza Frontiere ODV<br><a class="map-link" href="https://www.google.com/maps/search/?api=1&amp;query=Via+San+Pietro+25%2C+Valleggia%2C+Quiliano+SV%2C+Italia">Via San Pietro 25, Valleggia</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->';
}

function tsf_section_head_block_markup($slug, $body_blocks) {
    [$label, , , $image, $alt] = tsf_sections()[$slug];
    $img = esc_url(get_theme_file_uri($image));
    return '<!-- wp:columns {"className":"section-head"} -->
<div class="wp-block-columns section-head"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"eyebrow"} -->
<p class="eyebrow">' . esc_html($label) . '</p>
<!-- /wp:paragraph -->

' . $body_blocks . '</div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:image -->
<figure class="wp-block-image"><img src="' . $img . '" alt="' . esc_attr($alt) . '"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->';
}

function tsf_ensure_starter_pages() {
    $pages = [
        'home' => [
            'title' => 'Home',
            'order' => 0,
            'content' => tsf_hero_block_markup() . "\n\n" . tsf_explore_block_markup(),
        ],
        'associazione' => [
            'title' => 'Associazione',
            'order' => 1,
            'content' => tsf_section_head_block_markup(
                'associazione',
                "<!-- wp:heading {\"level\":1} -->\n<h1 class=\"wp-block-heading\">Amicizia<br>Gioco<br>Solidarietà</h1>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>Siamo un’organizzazione di volontariato nata a Valleggia nel 2013. Organizziamo attività per far incontrare generazioni diverse e condividere il piacere di giocare.</p>\n<!-- /wp:paragraph -->"
            ),
        ],
        'toplay' => [
            'title' => 'To Play',
            'order' => 2,
            'alt_slug' => 'to-play',
            'content' => tsf_section_head_block_markup(
                'to-play',
                "<!-- wp:heading {\"level\":1} -->\n<h1 class=\"wp-block-heading\">Uno spazio condiviso</h1>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>Un laboratorio di comunità ideato dai giovani dell’associazione negli spazi dell’ex Casa di Riposo San Giuseppe, a Valleggia.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>Lo spazio accoglie chi vuole studiare, lavorare insieme o organizzare attività con altre persone del paese.</p>\n<!-- /wp:paragraph -->"
            ),
        ],
        'festival' => [
            'title' => 'Festival',
            'order' => 3,
            'content' => tsf_section_head_block_markup(
                'festival',
                "<!-- wp:heading {\"level\":1} -->\n<h1 class=\"wp-block-heading\">Festival dei Giochi Antichi e di Strada</h1>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>Sul prato di Valleggia si gioca con trottole, giochi in legno e sfide di strada. Tagliate Senza Frontiere ODV organizza tre serate in cui generazioni diverse si incontrano tra laboratori, spettacoli e musica.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph {\"className\":\"festival-info\"} -->\n<p class=\"festival-info\"><strong>Dove si svolge</strong><br><a class=\"map-link\" href=\"https://www.google.com/maps/search/?api=1&amp;query=Campo+Sportivo+Valleggia%2C+Via+San+Pietro+25%2C+Quiliano\">Campo sportivo di Valleggia, Via San Pietro 25</a></p>\n<!-- /wp:paragraph -->"
            ),
        ],
        'erasmus' => [
            'title' => 'Erasmus+',
            'order' => 4,
            'content' => tsf_section_head_block_markup(
                'erasmus',
                "<!-- wp:heading {\"level\":1} -->\n<h1 class=\"wp-block-heading\">Esperienze<br>in Europa</h1>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>Tagliate Senza Frontiere ODV partecipa ai programmi europei per la gioventù (Erasmus+ e Corpo Europeo di Solidarietà) promuovendo scambi giovanili, volontariato internazionale, inclusione sociale ed educazione non formale.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph {\"className\":\"festival-info\"} -->\n<p class=\"festival-info\"><strong>Codice OID organizzazione:</strong> E10422593</p>\n<!-- /wp:paragraph -->"
            ) . "\n\n<!-- wp:heading {\"level\":2} -->\n<h2 class=\"wp-block-heading\">Come partecipare</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>Ogni opportunità ha requisiti specifici indicati nel singolo bando pubblicato sul sito. In linea generale:</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:table -->\n<figure class=\"wp-block-table\"><table><thead><tr><th>Tipologia</th><th>Età minima</th><th>Età massima</th><th>Requisiti e note</th></tr></thead><tbody><tr><td><strong>Youth Exchange</strong><br>(Scambio giovanile)</td><td>13 anni</td><td>30 anni</td><td>Il Group Leader deve avere almeno 18 anni, senza limite massimo.</td></tr><tr><td><strong>Training Course</strong><br>(Corso di formazione)</td><td>18 anni</td><td>Nessun limite</td><td>Rivolto a youth worker, educatori, formatori e volontari attivi nel sociale. Fare riferimento al singolo bando pubblicato sul sito.</td></tr></tbody></table></figure>\n<!-- /wp:table -->\n\n<!-- wp:columns {\"className\":\"erasmus-logos\"} -->\n<div class=\"wp-block-columns erasmus-logos\"><!-- wp:column -->\n<div class=\"wp-block-column\"><!-- wp:image -->\n<figure class=\"wp-block-image\"><img src=\"" . esc_url(get_theme_file_uri('erasmus-logo.svg')) . "\" alt=\"Logo ufficiale Erasmus+\"/></figure>\n<!-- /wp:image --></div>\n<!-- /wp:column -->\n\n<!-- wp:column -->\n<div class=\"wp-block-column\"><!-- wp:image -->\n<figure class=\"wp-block-image\"><img src=\"" . esc_url(get_theme_file_uri('eu-cofunded.svg')) . "\" alt=\"Cofinanziato dall'Unione europea\"/></figure>\n<!-- /wp:image --></div>\n<!-- /wp:column --></div>\n<!-- /wp:columns -->",
        ],
        'contatti' => [
            'title' => 'Contatti',
            'order' => 5,
            'content' => "<!-- wp:paragraph -->\n<p>Vuoi saperne di più sulle nostre attività, partecipare come volontario o proporre una collaborazione? Scrivici o vieni a trovarci a Valleggia.</p>\n<!-- /wp:paragraph -->\n\n" . tsf_contact_details_block_markup(),
        ],
    ];

    $home_id = 0;
    foreach ($pages as $slug => $data) {
        $existing = get_page_by_path($slug);
        if (!$existing && !empty($data['alt_slug'])) {
            $existing = get_page_by_path($data['alt_slug']);
        }
        if ($existing) {
            if ($slug === 'home') {
                $home_id = $existing->ID;
            }
            continue;
        }
        $page_id = wp_insert_post([
            'post_type' => 'page',
            'post_status' => 'publish',
            'post_title' => $data['title'],
            'post_name' => $slug,
            'post_content' => $data['content'],
            'menu_order' => $data['order'],
        ]);
        if ($slug === 'home' && !is_wp_error($page_id)) {
            $home_id = $page_id;
        }
    }

    if ($home_id && get_option('show_on_front') === 'posts') {
        update_option('show_on_front', 'page');
        update_option('page_on_front', $home_id);
    }
}

add_action('after_switch_theme', function () {
    foreach (tsf_sections() as $slug => [$label]) {
        if (!term_exists($slug, 'category')) {
            wp_insert_term($label, 'category', ['slug' => $slug]);
        }
    }
    tsf_ensure_starter_pages();
    flush_rewrite_rules();
});

add_action('init', function () {
    foreach (tsf_section_paths() as $slug => $path) {
        $query = 'index.php?category_name=' . $slug;
        add_rewrite_rule("^{$path}/?$", $query, 'top');
        add_rewrite_rule("^{$path}/page/([1-9][0-9]*)/?$", $query . '&paged=$matches[1]', 'top');
        add_rewrite_rule("^{$path}/feed/?$", $query . '&feed=rss2', 'top');
        add_rewrite_rule("^{$path}/feed/(feed|rdf|rss|rss2|atom)/?$", $query . '&feed=$matches[1]', 'top');
    }
});

add_action('pre_get_posts', function ($query) {
    if (!is_admin() && $query->is_main_query() && !$query->is_feed() && $query->is_category(array_keys(tsf_section_paths()))) {
        $query->set('orderby', ['menu_order' => 'ASC', 'date' => 'DESC', 'ID' => 'DESC']);
    }
});

add_filter('category_link', function ($link, $term_id) {
    if (!get_option('permalink_structure')) {
        return $link;
    }
    $term = get_term($term_id, 'category');
    $path = tsf_section_paths()[$term->slug ?? ''] ?? null;
    return $path ? home_url('/' . $path) : $link;
}, 10, 2);

function tsf_section_url($slug) {
    $path = tsf_section_paths()[$slug] ?? $slug;
    $page = get_page_by_path($path) ?: get_page_by_path($slug);
    if ($page && $page->post_status === 'publish') {
        return get_permalink($page);
    }
    $term = get_category_by_slug($slug);
    return $term ? get_category_link($term->term_id) : home_url('/');
}

function tsf_render_section_stories($category) {
    set_query_var('tsf_stories_category', $category);
    get_template_part('section-stories');
}

add_filter('body_class', function ($classes) {
    if (is_page('toplay') || is_page('to-play')) {
        $classes[] = 'category-to-play';
    } elseif (is_page('festival')) {
        $classes[] = 'category-festival';
    } elseif (is_page('erasmus')) {
        $classes[] = 'category-erasmus';
    } elseif (is_page('associazione')) {
        $classes[] = 'category-associazione';
    }
    return $classes;
});

function tsf_social_links($section, $label = null) {
    $instagram_handle = match ($section) {
        'festival' => 'festival_dei_giochi',
        'to-play' => 'toplay.lab',
        default => 'tagliatesenzafrontiere',
    };
    $channels = [
        'Instagram' => 'https://www.instagram.com/' . $instagram_handle . '/',
    ];
    if ($section === 'associazione') {
        $channels['Facebook'] = 'https://www.facebook.com/TagliateSenzaFrontiere';
    } elseif ($section === 'to-play') {
        $channels['WhatsApp'] = 'https://chat.whatsapp.com/C9bputTlXAGJTtHaasUSHy';
    }
    $label = $label ?? __('Seguici sui social', 'tagliate');
    ?>
    <div class="social-links" role="group" aria-label="<?php echo esc_attr($label); ?>">
        <span><?php echo esc_html($label); ?></span>
        <ul>
            <?php foreach ($channels as $platform => $url) : ?>
                <?php
                $account = match ($platform) {
                    'Instagram' => '@' . $instagram_handle,
                    'Facebook' => 'Tagliate Senza Frontiere',
                    'WhatsApp' => 'Toplay.lab',
                    default => '',
                };
                $link_label = $platform === 'WhatsApp'
                    ? sprintf(__('Comunità WhatsApp di %s', 'tagliate'), $account)
                    : $platform . ' ' . $account;
                ?>
                <li>
                    <a <?php if ($account !== '') : ?>class="social-account"<?php endif; ?> href="<?php echo esc_url($url); ?>" aria-label="<?php echo esc_attr($link_label); ?>" title="<?php echo esc_attr($link_label); ?>">
                        <span class="social-icon social-icon-<?php echo esc_attr(strtolower($platform)); ?>" aria-hidden="true"></span>
                        <?php if ($account !== '') : ?><span><?php echo esc_html($account); ?></span><?php endif; ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php
}

function tsf_photo($slug, $class = '') {
    [, , , $image, $alt] = tsf_sections()[$slug];
    if (is_file(__DIR__ . '/' . $image)) {
        printf('<img class="%s" src="%s" alt="%s" loading="lazy">', esc_attr($class), esc_url(get_theme_file_uri($image)), esc_attr($alt));
    } else {
        printf('<div class="%s placeholder %s" aria-hidden="true"></div>', esc_attr($class), esc_attr($slug));
    }
}

/**
 * Split a page's Gutenberg blocks into header intro HTML and full-width body HTML.
 *
 * Keeps the opening heading/paragraphs/buttons inside the two-column header,
 * and moves any subsequent blocks (columns, galleries, groups, or blocks after
 * a "More" block) below the header so they can use the full page width.
 */
function tsf_split_section_content($post) {
    if (!$post || trim($post->post_content) === '') {
        return ['', ''];
    }

    $blocks = array_values(array_filter(
        parse_blocks($post->post_content),
        static fn($block) => ($block['blockName'] !== null) || trim($block['innerHTML'] ?? '') !== ''
    ));

    if (empty($blocks)) {
        return ['', ''];
    }

    $intro_blocks = [];
    $body_blocks = [];
    $in_body = false;
    $intro_allowed = ['core/heading', 'core/paragraph', 'core/buttons'];

    foreach ($blocks as $block) {
        if ($in_body) {
            $body_blocks[] = $block;
            continue;
        }
        if ($block['blockName'] === 'core/more') {
            $in_body = true;
            continue;
        }
        if (in_array($block['blockName'], $intro_allowed, true)) {
            $intro_blocks[] = $block;
            continue;
        }
        $in_body = true;
        $body_blocks[] = $block;
    }

    $intro_html = $intro_blocks ? apply_filters('the_content', serialize_blocks($intro_blocks)) : '';
    $body_html = $body_blocks ? apply_filters('the_content', serialize_blocks($body_blocks)) : '';

    return [$intro_html, $body_html];
}

add_action('init', function () {
    if (!function_exists('register_block_pattern')) {
        return;
    }

    register_block_pattern_category('tagliate', [
        'label' => __('Tagliate Senza Frontiere', 'tagliate'),
    ]);

    register_block_pattern('tagliate/hero', [
        'title' => __('Hero Home', 'tagliate'),
        'description' => __('Sezione principale a due colonne per la home page.', 'tagliate'),
        'categories' => ['tagliate'],
        'content' => tsf_hero_block_markup(),
    ]);

    register_block_pattern('tagliate/explore', [
        'title' => __('Attività e progetti', 'tagliate'),
        'description' => __('Griglia a tre colonne con le sezioni del sito.', 'tagliate'),
        'categories' => ['tagliate'],
        'content' => tsf_explore_block_markup(),
    ]);

    register_block_pattern('tagliate/contact-details', [
        'title' => __('Dettagli di contatto', 'tagliate'),
        'description' => __('Riquadri modificabili per email e indirizzo.', 'tagliate'),
        'categories' => ['tagliate'],
        'content' => tsf_contact_details_block_markup(),
    ]);

    register_block_pattern('tagliate/section-highlight', [
        'title' => __('Riquadro informativo', 'tagliate'),
        'description' => __('Riquadro evidenziato per luoghi, orari o avvisi.', 'tagliate'),
        'categories' => ['tagliate'],
        'content' => '<!-- wp:paragraph {"className":"festival-info"} -->
<p class="festival-info"><strong>Dove si svolge</strong><br>Campo sportivo di Valleggia, Via San Pietro 25</p>
<!-- /wp:paragraph -->',
    ]);
});
