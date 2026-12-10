<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * BS5 Universal - contact page
 * Details come from the 'contact' section of config.inc.php.
 */
$bs5_email   = bs5_contact('email');
$bs5_phone   = bs5_contact('phone');
$bs5_address = bs5_contact('address');
$bs5_hours   = bs5_contact('hours');
$bs5_map     = bs5_contact('map_url');
$bs5_has_details = ($bs5_email . $bs5_phone . $bs5_address . $bs5_hours) !== '';

include __DIR__ . '/header.inc.php';
bs5_part('page-head', ['bs5_head_lead' => bs5_str('contact_text', 'Easiest way: a short message with what you need.')]);
?>

<?php if ($bs5_has_details): ?>
<section class="bs5-section bs5-section--tight">
    <div class="<?php echo bs5_e(bs5_container_class()); ?>">
        <div class="row g-4">
            <?php if ($bs5_email !== ''): ?>
            <div class="col-sm-6 col-lg-3">
                <a class="bs5-contact-card h-100" href="mailto:<?php echo bs5_e($bs5_email); ?>">
                    <span class="bs5-feature__icon"><?php echo bs5_icon('envelope', 22); ?></span>
                    <span class="bs5-contact-card__label"><?php echo bs5_e(bs5_str('email', 'Email')); ?></span>
                    <span class="bs5-contact-card__value"><?php echo bs5_e($bs5_email); ?></span>
                </a>
            </div>
            <?php endif; ?>
            <?php if ($bs5_phone !== ''): ?>
            <div class="col-sm-6 col-lg-3">
                <a class="bs5-contact-card h-100" href="tel:<?php echo bs5_e(preg_replace('/[^0-9+]/', '', $bs5_phone)); ?>">
                    <span class="bs5-feature__icon"><?php echo bs5_icon('phone', 22); ?></span>
                    <span class="bs5-contact-card__label"><?php echo bs5_e(bs5_str('phone', 'Phone')); ?></span>
                    <span class="bs5-contact-card__value"><?php echo bs5_e($bs5_phone); ?></span>
                </a>
            </div>
            <?php endif; ?>
            <?php if ($bs5_address !== ''): ?>
            <div class="col-sm-6 col-lg-3">
                <div class="bs5-contact-card h-100">
                    <span class="bs5-feature__icon"><?php echo bs5_icon('pin', 22); ?></span>
                    <span class="bs5-contact-card__label"><?php echo bs5_e(bs5_str('address', 'Address')); ?></span>
                    <span class="bs5-contact-card__value"><?php echo bs5_e($bs5_address); ?></span>
                </div>
            </div>
            <?php endif; ?>
            <?php if ($bs5_hours !== ''): ?>
            <div class="col-sm-6 col-lg-3">
                <div class="bs5-contact-card h-100">
                    <span class="bs5-feature__icon"><?php echo bs5_icon('clock', 22); ?></span>
                    <span class="bs5-contact-card__label"><?php echo bs5_e(bs5_str('hours', 'Hours')); ?></span>
                    <span class="bs5-contact-card__value"><?php echo bs5_e($bs5_hours); ?></span>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="bs5-section bs5-section--tight">
    <div class="<?php echo bs5_e(bs5_container_class()); ?>">
        <div class="row g-4 g-lg-5">
            <div class="<?php echo $bs5_map !== '' ? 'col-lg-7' : 'col-lg-9'; ?>">
                <?php bs5_part('article'); ?>
            </div>
            <?php if ($bs5_map !== ''): ?>
            <div class="col-lg-5">
                <div class="bs5-map">
                    <iframe src="<?php echo bs5_e($bs5_map); ?>" title="<?php echo bs5_e(bs5_str('contact', 'Contact')); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include __DIR__ . '/footer.inc.php'; ?>
