<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * BS5 Universal - page with the sidebar on the left
 */
include __DIR__ . '/header.inc.php';
?>
<?php bs5_part('page-head'); ?>

<section class="bs5-section">
    <div class="<?php echo bs5_e(bs5_container_class()); ?>">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-4 order-lg-1">
                <?php bs5_part('sidebar'); ?>
            </div>
            <div class="col-lg-8 order-lg-2">
                <?php bs5_part('article'); ?>
            </div>
        </div>
    </div>
</section>

<?php bs5_part('cta'); ?>
<?php include __DIR__ . '/footer.inc.php'; ?>
