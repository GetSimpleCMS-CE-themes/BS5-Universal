<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * BS5 Universal - home page: centred hero and a grid of page cards
 */
$bs5_heading = bs5_hero_headline();
$bs5_lead    = bs5_hero_lead();
$bs5_buttons = bs5_opt('hero_buttons', []);
$bs5_cards   = bs5_cards((int) bs5_opt('home_cards_limit', 6), ['index']);

include __DIR__ . '/header.inc.php';
?>
<section class="bs5-hero bs5-hero--center">
    <div class="<?php echo bs5_e(bs5_container_class()); ?>">
        <div class="bs5-hero__inner">
            <?php $bs5_tagline = trim((string) bs5_opt('tagline', '')); if ($bs5_tagline !== ''): ?>
            <span class="bs5-badge"><?php echo bs5_e($bs5_tagline); ?></span>
            <?php endif; ?>
            <h1 class="bs5-hero__title"><?php echo bs5_e($bs5_heading); ?></h1>
            <?php if ($bs5_lead !== ''): ?>
            <p class="bs5-hero__lead"><?php echo bs5_e($bs5_lead); ?></p>
            <?php endif; ?>
            <?php if (is_array($bs5_buttons) && $bs5_buttons): ?>
            <div class="bs5-hero__actions justify-content-center">
                <?php echo bs5_buttons_html($bs5_buttons); ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php bs5_part('cards', ['bs5_cards' => $bs5_cards, 'bs5_cards_title' => '']); ?>

<?php bs5_part('features'); ?>

<section class="bs5-section">
    <div class="<?php echo bs5_e(bs5_container_class()); ?>">
        <?php bs5_part('article'); ?>
    </div>
</section>

<?php bs5_part('cta'); ?>
<?php include __DIR__ . '/footer.inc.php'; ?>
