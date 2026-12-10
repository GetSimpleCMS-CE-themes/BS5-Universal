<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
global $content;
$bs5_content_raw = (string) $content;
$bs5_has_content = trim(strip_tags($bs5_content_raw)) !== ''
    || stripos($bs5_content_raw, '<img') !== false
    || stripos($bs5_content_raw, '<iframe') !== false
    || stripos($bs5_content_raw, '<video') !== false;
?>
<div class="<?php echo bs5_e(bs5_content_class()); ?>">
    <?php if ($bs5_has_content): ?>
        <?php get_page_content(); ?>
    <?php else: ?>
        <p class="bs5-empty"><?php echo bs5_e(bs5_str('empty', 'This page has no content yet.')); ?></p>
    <?php endif; ?>
</div>
