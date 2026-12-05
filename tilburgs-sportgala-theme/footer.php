
<footer class="site-footer gala-footer">

    <div class="container gala-footer__main">

        <!-- BRAND -->
        <div class="gala-footer__brand">

            <a
                href="<?php echo esc_url(home_url('/')); ?>"
                class="gala-footer__logo"
                aria-label="Tilburgs Sportgala - Homepage"
            >
                <img
                    src="<?php echo esc_url(
                        get_theme_file_uri('assets/images/logo-name.png')
                    ); ?>"
                    alt="Tilburgs Sportgala"
                    width="190"
                    height="95"
                    loading="lazy"
                >
            </a>

            <p><?php echo tsg_c_text('footer_tagline', 'global'); ?></p>

            <div class="gala-footer__socials">

                <?php foreach (tsg_social_accounts() as $platform => $account) : ?>

                    <a
                        class="gala-footer__social gala-footer__social--<?php echo esc_attr($platform); ?>"
                        href="<?php echo esc_url($account['url']); ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="<?php echo esc_attr(
                            'Tilburgs Sportgala op ' . $account['label']
                        ); ?>"
                        title="<?php echo esc_attr($account['label']); ?>"
                    >

                        <?php if ($platform === 'instagram') : ?>

                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.8"
                                 stroke-linecap="round"
                                 stroke-linejoin="round"
                                 aria-hidden="true">
                                <rect x="2" y="2" width="20" height="20" rx="5"/>
                                <circle cx="12" cy="12" r="4"/>
                                <circle cx="18" cy="6" r="1"
                                        fill="currentColor" stroke="none"/>
                            </svg>

                        <?php elseif ($platform === 'facebook') : ?>

                            <svg viewBox="0 0 24 24"
                                 fill="currentColor" aria-hidden="true">
                                <path d="M14.6 21v-8h2.7l.4-3.1h-3.1V8c0-.9.3-1.5 1.6-1.5h1.7V3.7c-.3 0-1.4-.1-2.6-.1-2.7 0-4.5 1.6-4.5 4.6v1.7H8V13h2.8v8h3.8Z"/>
                            </svg>

                        <?php else : ?>

                            <svg viewBox="0 0 24 24"
                                 fill="currentColor" aria-hidden="true">
                                <path d="M5.2 3a2.2 2.2 0 1 0 0 4.4 2.2 2.2 0 0 0 0-4.4ZM3.4 9h3.6v12H3.4V9Zm5.7 0h3.4v1.6h.1c.5-.9 1.6-1.9 3.4-1.9 3.6 0 4.2 2.4 4.2 5.5V21h-3.6v-6c0-1.4 0-3.1-1.9-3.1s-2.2 1.5-2.2 3V21H9.1V9Z"/>
                            </svg>

                        <?php endif; ?>

                    </a>

                <?php endforeach; ?>

            </div>

        </div>

       <nav class="gala-footer__navigation" aria-label="Footernavigatie">
    <h2><?php echo esc_html(tsg_c('footer_nav_title', 'global')); ?></h2>

    <?php if (has_nav_menu('primary')) : ?>
        <?php wp_nav_menu([
            'theme_location' => 'primary',
            'container'      => false,
            'menu_id'        => 'footer-primary-menu',
            'menu_class'     => 'gala-footer__links',
            'depth'          => 1,
            'fallback_cb'    => false,
        ]); ?>
    <?php else : ?>
        <ul>
            <?php
            $footer_pages = [
                'Terugblik'             => '/terugblik/',
                'Aanmelden prestaties'  => '/aanmelden-prestaties/#categorieen',
                'Stemmen'               => '/stemmen/',
                'Ondersteun & win'      => '/ondersteun-en-win/',
                'Partners & sponsoring' => '/partners-en-sponsoring/',
                'Over ons'              => '/over-ons/',
            ];
            foreach ($footer_pages as $label => $path) :
            ?>
                <li>
                    <a href="<?php echo esc_url(home_url($path)); ?>">
                        <?php echo esc_html($label); ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</nav>

        <!-- EVENT INFORMATION -->
        <div class="gala-footer__event">

            <h2><?php echo esc_html(tsg_c('footer_event_title', 'global')); ?></h2>

            <p>
                <span class="gala-footer__event-icon" aria-hidden="true">✦</span>
                <?php echo esc_html(tsg_c('event_date_label', 'global')); ?>
            </p>

            <p>
                <span class="gala-footer__event-icon" aria-hidden="true">⌖</span>
                <?php echo esc_html(tsg_c('venue_name', 'global')); ?>
            </p>

            <p class="gala-footer__address"><?php echo tsg_c_text('venue_address', 'global'); ?></p>

            <?php if (tsg_c('venue_map_url', 'global') !== '') : ?>
            <a
                class="gala-footer__map"
                href="<?php echo esc_url(tsg_c('venue_map_url', 'global')); ?>"
                target="_blank"
                rel="noopener noreferrer"
            >
                <?php echo esc_html(tsg_c('footer_map_label', 'global')); ?>
                <span aria-hidden="true">↗</span>
            </a>
            <?php endif; ?>

            <?php $footer_tickets = tsg_tickets(); ?>
            <?php if ($footer_tickets['open']) : ?>
            <a class="gala-footer__map gala-footer__tickets" href="<?php echo esc_url($footer_tickets['url']); ?>">
                <?php echo esc_html($footer_tickets['label']); ?>
                <span aria-hidden="true">→</span>
            </a>
            <?php endif; ?>

        </div>

    </div>
<div class="container gala-footer__foundation">
    <p>
        <strong><?php echo esc_html(tsg_c('foundation_name', 'global')); ?></strong><br>
        <?php echo esc_html(tsg_c('foundation_address', 'global')); ?>
    </p>
    <?php if (tsg_c('foundation_iban', 'global') !== '') : ?>
    <p><strong><?php echo esc_html(tsg_c('foundation_bank', 'global')); ?></strong> <?php echo esc_html(tsg_c('foundation_iban', 'global')); ?></p>
    <?php endif; ?>
    <?php if (tsg_c('foundation_kvk', 'global') !== '') : ?>
    <p><strong>KvK</strong> <?php echo esc_html(tsg_c('foundation_kvk', 'global')); ?></p>
    <?php endif; ?>
</div>
    <!-- BOTTOM BAR -->
    <div class="container gala-footer__bottom">

        <p>
            &copy; <?php echo esc_html(wp_date('Y')); ?>
            Tilburgs Sportgala
        </p>

        <div class="gala-footer__bottom-links">
            <?php if (get_privacy_policy_url()) : ?>
                <a href="<?php echo esc_url(
                    get_privacy_policy_url()
                ); ?>">
                    Privacyverklaring
                </a>
            <?php endif; ?>

            <span><?php echo esc_html(tsg_c('footer_bottom_note', 'global')); ?></span>
        </div>

    </div>

</footer>

<?php wp_footer(); ?></body></html>
