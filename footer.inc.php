<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * BS5 Universal - footer
 */
$bs5_assets       = bs5_asset_urls();
$bs5_menu         = bs5_menu_tree();
$bs5_email        = bs5_contact('email');
$bs5_phone        = bs5_contact('phone');
$bs5_address      = bs5_contact('address');
$bs5_hours        = bs5_contact('hours');
$bs5_note         = trim((string) bs5_opt('footer_note', ''));
$bs5_site_name    = trim((string) bs5_opt('logo_text', '')) !== '' ? (string) bs5_opt('logo_text') : get_site_name(false);
$bs5_logo_image   = trim((string) bs5_opt('logo_image', ''));
$bs5_initial      = function_exists('mb_substr') ? mb_substr($bs5_site_name, 0, 1, 'UTF-8') : substr($bs5_site_name, 0, 1);
?>
</main>

<footer class="bs5-footer">
    <div class="<?php echo bs5_e(bs5_container_class()); ?>">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-5">
                <a class="bs5-footer__brand" href="<?php get_site_url(); ?>">
                    <?php if ($bs5_logo_image !== ''): ?>
                        <img src="<?php echo bs5_e(bs5_media_url($bs5_logo_image)); ?>" alt="<?php echo bs5_e($bs5_site_name); ?>" class="bs5-brand__img">
                    <?php else: ?>
                        <span class="bs5-brand__mark" aria-hidden="true"><?php echo bs5_e($bs5_initial); ?></span>
                    <?php endif; ?>
                    <span class="bs5-footer__name"><?php echo bs5_e($bs5_site_name); ?></span>
                </a>
                <?php if ($bs5_note !== ''): ?>
                <p class="bs5-footer__note"><?php echo bs5_e($bs5_note); ?></p>
                <?php endif; ?>
            </div>

            <div class="col-6 col-lg-3">
                <h2 class="bs5-footer__title"><?php echo bs5_e(bs5_str('menu', 'Menu')); ?></h2>
                <ul class="bs5-footer__list">
                    <?php foreach ($bs5_menu as $bs5_item): ?>
                    <li><a href="<?php echo bs5_e($bs5_item['url']); ?>"><?php echo bs5_e($bs5_item['label']); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <?php if (($bs5_email . $bs5_phone . $bs5_address . $bs5_hours) !== ''): ?>
            <div class="col-6 col-lg-4">
                <h2 class="bs5-footer__title"><?php echo bs5_e(bs5_str('contact', 'Kontakt')); ?></h2>
                <ul class="bs5-footer__list bs5-footer__contact">
                    <?php if ($bs5_email !== ''): ?>
                    <li><?php echo bs5_icon('envelope', 18); ?><a href="mailto:<?php echo bs5_e($bs5_email); ?>"><?php echo bs5_e($bs5_email); ?></a></li>
                    <?php endif; ?>
                    <?php if ($bs5_phone !== ''): ?>
                    <li><?php echo bs5_icon('phone', 18); ?><a href="tel:<?php echo bs5_e(preg_replace('/[^0-9+]/', '', $bs5_phone)); ?>"><?php echo bs5_e($bs5_phone); ?></a></li>
                    <?php endif; ?>
                    <?php if ($bs5_address !== ''): ?>
                    <li><?php echo bs5_icon('pin', 18); ?><span><?php echo bs5_e($bs5_address); ?></span></li>
                    <?php endif; ?>
                    <?php if ($bs5_hours !== ''): ?>
                    <li><?php echo bs5_icon('clock', 18); ?><span><?php echo bs5_e($bs5_hours); ?></span></li>
                    <?php endif; ?>
                </ul>
            </div>
            <?php endif; ?>
        </div>

        <div class="bs5-footer__bottom">
            <p class="mb-0">&copy; <?php echo bs5_e(bs5_year()); ?> <?php echo bs5_e($bs5_site_name); ?></p>
            <?php if (bs5_opt('credits', true)): ?>
            <p class="mb-0 bs5-footer__credits">
                <a href="https://getsimple-ce.ovh/" target="_blank" rel="noopener">GetSimple CMS CE</a>
                &middot; BS5 Universal theme
            </p>
            <?php endif; ?>
        </div>
    </div>
</footer>

<?php if (bs5_opt('back_to_top', true)): ?>
<button class="btn bs5-top" type="button" data-bs5-top aria-label="<?php echo bs5_e(bs5_str('back_to_top', 'Back to top')); ?>" title="<?php echo bs5_e(bs5_str('back_to_top', 'Back to top')); ?>">
    <?php echo bs5_icon('arrow-up', 18); ?>
</button>
<?php endif; ?>

<script src="<?php echo bs5_e($bs5_assets[1]); ?>" defer></script>
<script src="<?php echo bs5_e(bs5_theme_file('js/theme.js')); ?>" defer></script>
<?php if (function_exists('exec_action')) { exec_action('theme-footer'); } ?>
<?php get_footer(); ?>
</body>
</html>
