<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * Grid of page cards. Variables: $bs5_cards (from bs5_cards()), $bs5_cards_title.
 */
$bs5_cards       = isset($bs5_cards) && is_array($bs5_cards) ? $bs5_cards : [];
$bs5_cards_title = isset($bs5_cards_title) ? (string) $bs5_cards_title : '';
if (!$bs5_cards) {
    return;
}
?>
<section class="bs5-section">
    <div class="<?php echo bs5_e(bs5_container_class()); ?>">
        <?php if ($bs5_cards_title !== ''): ?>
        <div class="bs5-section__head">
            <h2 class="bs5-section__title"><?php echo bs5_e($bs5_cards_title); ?></h2>
        </div>
        <?php endif; ?>
        <div class="row g-4">
            <?php foreach ($bs5_cards as $bs5_card): ?>
            <div class="col-md-6 col-lg-4">
                <a class="bs5-card h-100" href="<?php echo bs5_e($bs5_card['url']); ?>">
                    <span class="bs5-card__icon"><?php echo bs5_icon('grid', 22); ?></span>
                    <h3 class="bs5-card__title"><?php echo bs5_e($bs5_card['label']); ?></h3>
                    <?php if (!empty($bs5_card['text'])): ?>
                    <p class="bs5-card__text"><?php echo bs5_e($bs5_card['text']); ?></p>
                    <?php endif; ?>
                    <span class="bs5-card__link"><?php echo bs5_e(bs5_str('read_more', 'Read more')); ?> <?php echo bs5_icon('arrow-right', 16); ?></span>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
