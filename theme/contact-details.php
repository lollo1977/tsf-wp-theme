<div class="contact-details">
    <div>
        <h2><?php esc_html_e('Scrivici', 'tagliate'); ?></h2>
        <?php if (is_page('contatti')) : ?>
            <ul class="contact-email-list">
                <li><strong>Informazioni generali e associazione</strong><br><a class="email-link" href="mailto:associazione@tagliatesenzafrontiere.it"><span>associazione@tagliatesenzafrontiere.it</span></a></li>
                <li><strong>Progetti e scambi Erasmus+</strong><br><a class="email-link" href="mailto:erasmus@tagliatesenzafrontiere.it"><span>erasmus@tagliatesenzafrontiere.it</span></a></li>
                <li><strong>Festival dei Giochi Antichi e di Strada</strong><br><a class="email-link" href="mailto:festival@tagliatesenzafrontiere.it"><span>festival@tagliatesenzafrontiere.it</span></a></li>
                <li><strong>Progetto Toplay</strong><br><a class="email-link" href="mailto:toplay@tagliatesenzafrontiere.it"><span>toplay@tagliatesenzafrontiere.it</span></a></li>
                <li><strong>Assistenza tecnica, sito web e domini</strong><br><a class="email-link" href="mailto:postmaster@tagliatesenzafrontiere.it"><span>postmaster@tagliatesenzafrontiere.it</span></a></li>
            </ul>
        <?php else : ?>
            <a class="email-link" href="mailto:associazione@tagliatesenzafrontiere.it"><span>associazione@tagliatesenzafrontiere.it</span></a>
        <?php endif; ?>
    </div>
    <div>
        <h2><?php esc_html_e('Dove siamo', 'tagliate'); ?></h2>
        <address>
            Tagliate Senza Frontiere ODV<br>
            <a class="map-link" href="https://www.google.com/maps/search/?api=1&amp;query=Via+San+Pietro+25%2C+Valleggia%2C+Quiliano+SV%2C+Italia">Via San Pietro 25, Valleggia</a>
        </address>
    </div>
    <div class="contact-social">
        <h2><?php esc_html_e('Seguici sui social', 'tagliate'); ?></h2>
        <div class="contact-social-groups">
            <?php foreach (tsf_sections() as $section => [$label]) : ?>
                <?php tsf_social_links($section, $label); ?>
            <?php endforeach; ?>
        </div>
    </div>
</div>
