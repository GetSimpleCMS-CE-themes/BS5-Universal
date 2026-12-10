<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * BS5 Universal - header
 * All data is prepared below.
 */
global $LANG;

$bs5_style       = bs5_nav_style();
$bs5_items       = bs5_menu_tree();
$bs5_current     = bs5_slug();
$bs5_mode        = (string) bs5_opt('color_mode', 'auto');
$bs5_mode        = in_array($bs5_mode, ['auto', 'light', 'dark'], true) ? $bs5_mode : 'auto';
$bs5_accent      = (string) bs5_opt('accent', '#3b5bdb');
$bs5_accent_dark = (string) bs5_opt('accent_dark', '#8da2fb');
$bs5_lang        = !empty($LANG) ? str_replace('_', '-', (string) $LANG) : 'en';

$bs5_cta      = bs5_opt('nav_cta', []);
$bs5_cta_on   = !is_array($bs5_cta) || !isset($bs5_cta['enabled']) || $bs5_cta['enabled'];
$bs5_cta_lbl  = is_array($bs5_cta) && !empty($bs5_cta['label']) ? (string) $bs5_cta['label'] : bs5_str('contact', 'Kontakt');
$bs5_cta_href = bs5_cta_url();

$bs5_logo_text  = trim((string) bs5_opt('logo_text', ''));
$bs5_logo_image = trim((string) bs5_opt('logo_image', ''));
$bs5_site_name  = $bs5_logo_text !== '' ? $bs5_logo_text : get_site_name(false);
$bs5_tagline    = trim((string) bs5_opt('tagline', ''));
$bs5_home_url   = get_site_url(false);

$bs5_assets = bs5_asset_urls();

/* Brand: image or initial plus the site name */
$bs5_brand_html = '<a class="navbar-brand bs5-brand" href="' . bs5_e($bs5_home_url) . '">';
if ($bs5_logo_image !== '') {
    $bs5_brand_html .= '<img src="' . bs5_e(bs5_media_url($bs5_logo_image)) . '" alt="' . bs5_e($bs5_site_name) . '" class="bs5-brand__img">';
} else {
    $bs5_initial = function_exists('mb_substr') ? mb_substr($bs5_site_name, 0, 1, 'UTF-8') : substr($bs5_site_name, 0, 1);
    $bs5_brand_html .= '<span class="bs5-brand__mark" aria-hidden="true">' . bs5_e($bs5_initial) . '</span>';
}
$bs5_brand_html .= '<span class="bs5-brand__text"><span class="bs5-brand__name">' . bs5_e($bs5_site_name) . '</span>';
if ($bs5_tagline !== '') {
    $bs5_brand_html .= '<span class="bs5-brand__tag">' . bs5_e($bs5_tagline) . '</span>';
}
$bs5_brand_html .= '</span></a>';

/* Light and dark mode toggle */
$bs5_toggle_html = '<button class="btn bs5-mode-toggle" type="button" data-bs5-mode-toggle'
    . ' data-label-light="' . bs5_e(bs5_str('theme_light', 'Switch to light mode')) . '"'
    . ' data-label-dark="' . bs5_e(bs5_str('theme_dark', 'Switch to dark mode')) . '"'
    . ' aria-label="' . bs5_e(bs5_str('theme_dark', 'Switch to dark mode')) . '" title="' . bs5_e(bs5_str('theme_dark', 'Switch to dark mode')) . '">'
    . '<span class="bs5-mode-toggle__icon" data-mode-icon>' . bs5_icon('moon', 18) . '</span>'
    . '</button>';

$bs5_desc = trim((string) get_page_meta_desc(false));
if ($bs5_desc === '') {
    $bs5_desc = trim((string) bs5_opt('hero_lead', ''));
}
?>
<!DOCTYPE html>
<html lang="<?php echo bs5_e($bs5_lang); ?>" data-bs-theme="light" data-bs5-default="<?php echo bs5_e($bs5_mode); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php get_page_clean_title(); ?> - <?php get_site_name(); ?></title>
    <?php if ($bs5_desc !== ''): ?>
    <meta name="description" content="<?php echo bs5_e($bs5_desc); ?>">
    <?php endif; ?>
    <?php $bs5_keywords = trim((string) get_page_meta_keywords(false)); if ($bs5_keywords !== ''): ?>
    <meta name="keywords" content="<?php echo bs5_e($bs5_keywords); ?>">
    <?php endif; ?>

    <script>
    /* Applies the colour mode before paint, so there is no flash. */
    (function () {
        try {
            var root = document.documentElement;
            var saved = localStorage.getItem('bs5-color-mode');
            var mode = saved === 'dark' || saved === 'light' ? saved : root.getAttribute('data-bs5-default');
            if (mode === 'auto' || !mode) {
                mode = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            }
            root.setAttribute('data-bs-theme', mode);
            var meta = document.createElement('meta');
            meta.name = 'theme-color';
            meta.content = mode === 'dark' ? '#0f1116' : '#ffffff';
            document.head.appendChild(meta);
        } catch (e) {}
    })();
    </script>

    <link rel="stylesheet" href="<?php echo bs5_e($bs5_assets[0]); ?>">
    <link rel="stylesheet" href="<?php echo bs5_e(bs5_theme_file('css/style.css')); ?>">
    <style>
        :root {
            --bs5-accent: <?php echo bs5_e($bs5_accent); ?>;
            --bs5-accent-dark: <?php echo bs5_e($bs5_accent_dark); ?>;
        }
    </style>
    <?php get_header(); ?>
    <?php if (function_exists('exec_action')) { exec_action('theme-header'); } ?>
</head>
<body class="<?php echo bs5_e(bs5_body_classes()); ?>">

<a class="visually-hidden-focusable bs5-skip" href="#main"><?php echo bs5_e(bs5_str('skip', 'Skip to content')); ?></a>

<header class="bs5-header" data-bs5-header>
<?php if ($bs5_style === 'minimal'): ?>

    <nav class="navbar navbar-expand-lg" aria-label="<?php echo bs5_e(bs5_str('menu', 'Menu')); ?>">
        <div class="<?php echo bs5_e(bs5_container_class()); ?>">
            <?php echo $bs5_brand_html; ?>
            <div class="d-flex align-items-center gap-1 ms-auto">
                <?php echo $bs5_toggle_html; ?>
                <button class="btn bs5-burger" type="button" data-bs-toggle="offcanvas" data-bs-target="#bs5Drawer"
                        aria-controls="bs5Drawer" aria-label="<?php echo bs5_e(bs5_str('open_menu', 'Open menu')); ?>">
                    <?php echo bs5_icon('menu', 24); ?>
                </button>
            </div>
        </div>
    </nav>

<?php elseif ($bs5_style === 'centered'): ?>

    <nav class="navbar navbar-expand-lg" aria-label="<?php echo bs5_e(bs5_str('menu', 'Menu')); ?>">
        <div class="<?php echo bs5_e(bs5_container_class()); ?> flex-lg-column bs5-nav-centered">
            <div class="d-flex align-items-center w-100 gap-2 bs5-nav-centered__top">
                <button class="navbar-toggler order-1" type="button" data-bs-toggle="collapse" data-bs-target="#bs5Nav"
                        aria-controls="bs5Nav" aria-expanded="false" aria-label="<?php echo bs5_e(bs5_str('open_menu', 'Open menu')); ?>">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="order-2 order-lg-1 flex-grow-1 d-flex justify-content-center justify-content-lg-center">
                    <?php echo $bs5_brand_html; ?>
                </div>
                <div class="order-3 d-flex align-items-center gap-1">
                    <?php echo $bs5_toggle_html; ?>
                    <?php if ($bs5_cta_on): ?>
                    <a class="btn btn-accent btn-sm d-none d-lg-inline-flex" href="<?php echo bs5_e($bs5_cta_href); ?>"><?php echo bs5_e($bs5_cta_lbl); ?></a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="collapse navbar-collapse w-100" id="bs5Nav">
                <div class="d-flex justify-content-lg-center w-100">
                    <?php echo bs5_nav_list($bs5_items, $bs5_current); ?>
                </div>
                <?php if ($bs5_cta_on): ?>
                <div class="d-lg-none pt-3">
                    <a class="btn btn-accent w-100" href="<?php echo bs5_e($bs5_cta_href); ?>"><?php echo bs5_e($bs5_cta_lbl); ?></a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </nav>

<?php elseif ($bs5_style === 'split'): ?>
    <?php [$bs5_left, $bs5_right] = bs5_half_items($bs5_items); ?>
    <nav class="navbar navbar-expand-lg" aria-label="<?php echo bs5_e(bs5_str('menu', 'Menu')); ?>">
        <div class="<?php echo bs5_e(bs5_container_class()); ?> bs5-nav-split">
            <div class="d-flex align-items-center gap-2 d-lg-none w-100">
                <?php echo $bs5_brand_html; ?>
                <div class="ms-auto d-flex align-items-center gap-1">
                    <?php echo $bs5_toggle_html; ?>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#bs5Nav"
                            aria-controls="bs5Nav" aria-expanded="false" aria-label="<?php echo bs5_e(bs5_str('open_menu', 'Open menu')); ?>">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                </div>
            </div>
            <div class="collapse navbar-collapse" id="bs5Nav">
                <div class="bs5-nav-split__inner w-100 align-items-center">
                    <div class="bs5-nav-split__side bs5-nav-split__side--left">
                        <?php echo bs5_nav_list($bs5_left, $bs5_current); ?>
                    </div>
                    <div class="bs5-nav-split__brand d-none d-lg-flex"><?php echo $bs5_brand_html; ?></div>
                    <div class="bs5-nav-split__side bs5-nav-split__side--right">
                        <?php echo bs5_nav_list($bs5_right, $bs5_current); ?>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2 justify-content-lg-end pt-2 pt-lg-0">
                    <span class="d-none d-lg-inline-flex"><?php echo $bs5_toggle_html; ?></span>
                    <?php if ($bs5_cta_on): ?>
                    <a class="btn btn-accent" href="<?php echo bs5_e($bs5_cta_href); ?>"><?php echo bs5_e($bs5_cta_lbl); ?></a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

<?php else: /* classic */ ?>

    <nav class="navbar navbar-expand-lg" aria-label="<?php echo bs5_e(bs5_str('menu', 'Menu')); ?>">
        <div class="<?php echo bs5_e(bs5_container_class()); ?>">
            <?php echo $bs5_brand_html; ?>
            <div class="d-flex align-items-center gap-2 order-lg-3 ms-auto ms-lg-2">
                <?php echo $bs5_toggle_html; ?>
                <?php if ($bs5_cta_on): ?>
                <a class="btn btn-accent btn-sm d-none d-lg-inline-flex" href="<?php echo bs5_e($bs5_cta_href); ?>"><?php echo bs5_e($bs5_cta_lbl); ?></a>
                <?php endif; ?>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#bs5Nav"
                        aria-controls="bs5Nav" aria-expanded="false" aria-label="<?php echo bs5_e(bs5_str('open_menu', 'Open menu')); ?>">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>
            <div class="collapse navbar-collapse order-lg-2" id="bs5Nav">
                <div class="ms-lg-auto">
                    <?php echo bs5_nav_list($bs5_items, $bs5_current); ?>
                </div>
                <?php if ($bs5_cta_on): ?>
                <a class="btn btn-accent w-100 mt-3 d-lg-none" href="<?php echo bs5_e($bs5_cta_href); ?>"><?php echo bs5_e($bs5_cta_lbl); ?></a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

<?php endif; ?>
</header>

<?php if ($bs5_style === 'minimal'): ?>
    <div class="offcanvas offcanvas-end bs5-drawer" tabindex="-1" id="bs5Drawer" aria-labelledby="bs5DrawerLabel">
        <div class="offcanvas-header">
            <h2 class="offcanvas-title h5" id="bs5DrawerLabel"><?php echo bs5_e(bs5_str('menu', 'Menu')); ?></h2>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="<?php echo bs5_e(bs5_str('close', 'Close')); ?>"></button>
        </div>
        <div class="offcanvas-body">
            <?php echo bs5_nav_list($bs5_items, $bs5_current, true); ?>
            <?php if ($bs5_cta_on): ?>
            <a class="btn btn-accent w-100 mt-4" href="<?php echo bs5_e($bs5_cta_href); ?>"><?php echo bs5_e($bs5_cta_lbl); ?></a>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>

<main id="main" class="bs5-main">
