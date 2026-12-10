<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * Page header: breadcrumbs, title, optional subheading.
 * Variables: $bs5_head_lead (text), $bs5_head_align ('left'|'center'), $bs5_head_compact (bool).
 */
$bs5_head_lead    = isset($bs5_head_lead) ? trim((string) $bs5_head_lead) : '';
$bs5_head_align   = isset($bs5_head_align) ? (string) $bs5_head_align : 'left';
$bs5_head_compact = !empty($bs5_head_compact);
?>
<section class="bs5-page-head<?php echo $bs5_head_align === 'center' ? ' bs5-page-head--center' : ''; ?><?php echo $bs5_head_compact ? ' bs5-page-head--compact' : ''; ?>">
    <div class="<?php echo bs5_e(bs5_container_class()); ?>">
        <?php echo bs5_breadcrumbs(); ?>
        <h1 class="bs5-page-head__title"><?php get_page_clean_title(); ?></h1>
        <?php if ($bs5_head_lead !== ''): ?>
        <p class="bs5-page-head__lead"><?php echo bs5_e($bs5_head_lead); ?></p>
        <?php endif; ?>
    </div>
</section>
