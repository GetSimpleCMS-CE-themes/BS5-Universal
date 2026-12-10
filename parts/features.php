<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
$bs5_features = bs5_opt('features', []);
if (!is_array($bs5_features) || !$bs5_features) {
    return;
}
$bs5_features_alt = !empty($bs5_features_alt);
?>
<section class="bs5-section bs5-section--tight<?php echo $bs5_features_alt ? ' bs5-section--alt' : ''; ?>">
    <div class="<?php echo bs5_e(bs5_container_class()); ?>">
        <div class="row g-4">
            <?php foreach ($bs5_features as $bs5_feature): ?>
            <div class="col-md-4">
                <div class="bs5-feature h-100">
                    <span class="bs5-feature__icon"><?php echo bs5_icon(isset($bs5_feature['icon']) ? $bs5_feature['icon'] : 'check', 22); ?></span>
                    <h2 class="bs5-feature__title"><?php echo bs5_e(isset($bs5_feature['title']) ? $bs5_feature['title'] : ''); ?></h2>
                    <p class="bs5-feature__text mb-0"><?php echo bs5_e(isset($bs5_feature['text']) ? $bs5_feature['text'] : ''); ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
