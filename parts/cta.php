<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
$bs5_cta = bs5_opt('cta', []);
if (!is_array($bs5_cta) || empty($bs5_cta['enabled'])) {
    return;
}
$bs5_cta_title = isset($bs5_cta['title']) ? (string) $bs5_cta['title'] : '';
$bs5_cta_text  = isset($bs5_cta['text']) ? (string) $bs5_cta['text'] : '';
$bs5_cta_label = isset($bs5_cta['label']) && $bs5_cta['label'] !== '' ? (string) $bs5_cta['label'] : bs5_str('contact', 'Kontakt');
$bs5_cta_url   = isset($bs5_cta['url']) && trim((string) $bs5_cta['url']) !== '' ? (string) $bs5_cta['url'] : bs5_contact_url();
?>
<section class="bs5-cta">
    <div class="<?php echo bs5_e(bs5_container_class()); ?>">
        <div class="bs5-cta__inner">
            <div>
                <?php if ($bs5_cta_title !== ''): ?>
                <h2 class="bs5-cta__title"><?php echo bs5_e($bs5_cta_title); ?></h2>
                <?php endif; ?>
                <?php if ($bs5_cta_text !== ''): ?>
                <p class="bs5-cta__text mb-0"><?php echo bs5_e($bs5_cta_text); ?></p>
                <?php endif; ?>
            </div>
            <a class="btn btn-accent btn-lg" href="<?php echo bs5_e($bs5_cta_url); ?>"><?php echo bs5_e($bs5_cta_label); ?> <?php echo bs5_icon('arrow-right', 18); ?></a>
        </div>
    </div>
</section>
