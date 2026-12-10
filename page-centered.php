<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * BS5 Universal - reading layout: narrow column, centred title
 */
include __DIR__ . '/header.inc.php';
bs5_part('page-head', ['bs5_head_align' => 'center']);
?>
<section class="bs5-section">
    <div class="<?php echo bs5_e(bs5_container_class()); ?>">
        <div class="row justify-content-center">
            <div class="col-lg-9 col-xl-8">
                <?php bs5_part('article'); ?>
            </div>
        </div>
    </div>
</section>

<?php bs5_part('cta'); ?>
<?php include __DIR__ . '/footer.inc.php'; ?>
