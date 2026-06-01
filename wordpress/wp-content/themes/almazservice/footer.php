<?php

declare(strict_types=1);

$email = (string) almaz_option('email');
$address = (string) almaz_option('address');
$footer_text = (string) almaz_option('footer_text');
?>
</main>
<?php
$footer_title = (string) almaz_option('footer_cta_title');
$footer_secondary = almaz_option('footer_secondary_cta');
$phone = (string) almaz_option('phone');
$phone_link = (string) almaz_option('phone_link', preg_replace('/\D+/', '', $phone));
?>
<footer class="site-footer<?php echo almaz_is_plex_layout() ? ' site-footer--plex' : ''; ?>">
    <?php if (almaz_is_plex_layout() && $footer_title !== '') : ?>
        <div class="site-footer__cta-bar">
            <div class="container">
                <p class="site-footer__cta-title"><?php echo esc_html($footer_title); ?></p>
                <div class="site-footer__cta-actions">
                    <?php almaz_button(almaz_primary_cta_link(), 'btn btn--primary'); ?>
                    <?php if ($footer_secondary) {
                        almaz_button($footer_secondary, 'btn btn--outline');
                    } ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
    <div class="container site-footer__inner">
        <div class="site-footer__brand">
            <?php almaz_the_logo(); ?>
            <?php if ($footer_text !== '') : ?>
                <p class="site-footer__copy"><?php echo esc_html($footer_text); ?></p>
            <?php endif; ?>
        </div>
        <div class="site-footer__contacts">
            <?php if ($email !== '') : ?>
                <p><a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a></p>
            <?php endif; ?>
            <?php if ($phone !== '') : ?>
                <p><a href="tel:<?php echo esc_attr($phone_link); ?>"><?php echo esc_html($phone); ?></a></p>
            <?php endif; ?>
            <?php if ($address !== '') : ?>
                <p><?php echo nl2br(esc_html($address)); ?></p>
            <?php endif; ?>
            <?php
            $social = almaz_option('social_links', []);
            if (is_array($social)) :
                echo '<ul class="site-footer__social">';
                for ($i = 1; $i <= 4; $i++) {
                    $link = almaz_link_array($social['link_' . $i] ?? null);
                    if ($link['title'] === '' || $link['url'] === '#') {
                        continue;
                    }
                    printf(
                        '<li><a href="%s"%s>%s</a></li>',
                        esc_url($link['url']),
                        $link['target'] ? ' target="_blank" rel="noopener"' : '',
                        esc_html($link['title'])
                    );
                }
                echo '</ul>';
            endif;
            ?>
        </div>
        <?php
        wp_nav_menu([
            'theme_location' => 'footer',
            'container' => 'nav',
            'container_class' => 'site-footer__nav',
            'menu_class' => 'site-footer__menu',
            'fallback_cb' => '__return_false',
        ]);
        ?>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
