<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
$bs5_children = bs5_child_pages();
$bs5_email    = bs5_contact('email');
$bs5_phone    = bs5_contact('phone');
?>
<aside class="bs5-sidebar">
    <?php if ($bs5_children): ?>
    <div class="bs5-widget">
        <h2 class="bs5-widget__title"><?php echo bs5_e(bs5_str('pages', 'Explore more')); ?></h2>
        <ul class="bs5-widget__list">
            <?php foreach ($bs5_children as $bs5_child): ?>
            <li><a href="<?php echo bs5_e($bs5_child['url']); ?>"><?php echo bs5_e($bs5_child['label']); ?><?php echo bs5_icon('arrow-right', 15); ?></a></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>

    <?php if ($bs5_email !== '' || $bs5_phone !== ''): ?>
    <div class="bs5-widget bs5-widget--accent">
        <h2 class="bs5-widget__title"><?php echo bs5_e(bs5_str('contact_title', 'Let us talk')); ?></h2>
        <p class="bs5-widget__text"><?php echo bs5_e(bs5_str('contact_text', 'Easiest way: a short message with what you need.')); ?></p>
        <?php if ($bs5_email !== ''): ?>
        <a class="btn btn-accent w-100 mb-2" href="mailto:<?php echo bs5_e($bs5_email); ?>"><?php echo bs5_icon('envelope', 17); ?> <?php echo bs5_e(bs5_str('email_us', 'Send a message')); ?></a>
        <?php endif; ?>
        <?php if ($bs5_phone !== ''): ?>
        <a class="btn btn-soft w-100" href="tel:<?php echo bs5_e(preg_replace('/[^0-9+]/', '', $bs5_phone)); ?>"><?php echo bs5_icon('phone', 17); ?> <?php echo bs5_e($bs5_phone); ?></a>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</aside>
