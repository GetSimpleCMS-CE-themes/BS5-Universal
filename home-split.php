<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * BS5 Universal - home page: split layout (image and text)
 */
$bs5_heading = bs5_hero_headline();
$bs5_lead    = bs5_hero_lead();
$bs5_buttons = bs5_opt('hero_buttons', []);
$bs5_image   = trim((string) bs5_opt('hero_image', ''));
$bs5_cards   = bs5_cards((int) bs5_opt('home_cards_limit', 6), ['index']);

include __DIR__ . '/header.inc.php';
?>
<section class="bs5-hero bs5-hero--split">
    <div class="<?php echo bs5_e(bs5_container_class()); ?>">
        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-lg-5 order-lg-1">
                <?php if ($bs5_image !== ''): ?>
                <figure class="bs5-hero__media bs5-hero__media--offset">
                    <img src="<?php echo bs5_e(bs5_theme_url() . '/' . ltrim($bs5_image, '/')); ?>" alt="" width="960" height="720" loading="eager">
                </figure>
                <?php else: ?>
                <div class="bs5-hero__panel" aria-hidden="true">
                    <span class="bs5-hero__panel-line"></span>
                    <span class="bs5-hero__panel-line"></span>
                    <span class="bs5-hero__panel-line short"></span>
                </div>
                <?php endif; ?>
            </div>
            <div class="col-lg-7 order-lg-2">
                <h1 class="bs5-hero__title"><?php echo bs5_e($bs5_heading); ?></h1>
                <?php if ($bs5_lead !== ''): ?>
                <p class="bs5-hero__lead"><?php echo bs5_e($bs5_lead); ?></p>
                <?php endif; ?>
                <?php if (is_array($bs5_buttons) && $bs5_buttons): ?>
                <div class="bs5-hero__actions">
                    <?php echo bs5_buttons_html($bs5_buttons); ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php bs5_part('features', ['bs5_features_alt' => true]); ?>

<section class="bs5-section">
    <div class="<?php echo bs5_e(bs5_container_class()); ?>">
        <?php bs5_part('article'); ?>
    </div>
</section>

<?php bs5_part('cards', ['bs5_cards' => $bs5_cards, 'bs5_cards_title' => bs5_str('pages', 'Explore more')]); ?>

<?php bs5_part('cta'); ?>
<?php include __DIR__ . '/footer.inc.php'; ?>
