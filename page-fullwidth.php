<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * BS5 Universal - full width page (galleries, tables, maps)
 */
include __DIR__ . '/header.inc.php';
bs5_part('page-head', ['bs5_head_compact' => true]);
?>
<section class="bs5-section">
    <div class="<?php echo bs5_e(bs5_container_class()); ?>">
        <?php bs5_part('article'); ?>
    </div>
</section>

<?php bs5_part('cta'); ?>
<?php include __DIR__ . '/footer.inc.php'; ?>
