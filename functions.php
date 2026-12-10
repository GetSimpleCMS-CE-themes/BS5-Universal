<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * BS5 Universal - theme helpers for GetSimple CMS CE
 *
 * Every function is prefixed with bs5_ so it cannot clash with other themes
 * or plugins. GetSimple globals ($content, $pagesArray, $data_index) are only
 * read, never modified.
 */

/* -------------------------------------------------------------------------
 * CONFIGURATION
 * ---------------------------------------------------------------------- */

if (!function_exists('bs5_config')) {
    function bs5_config()
    {
        static $config = null;
        if ($config === null) {
            $file = __DIR__ . '/config.inc.php';
            $config = is_file($file) ? include $file : [];
            if (!is_array($config)) {
                $config = [];
            }
        }
        return $config;
    }
}

if (!function_exists('bs5_opt')) {
    function bs5_opt($key, $default = '')
    {
        $config = bs5_config();
        if (!array_key_exists($key, $config)) {
            return $default;
        }
        return $config[$key];
    }
}

if (!function_exists('bs5_str')) {
    function bs5_str($key, $fallback = '')
    {
        $strings = bs5_opt('strings', []);
        if (is_array($strings) && isset($strings[$key]) && $strings[$key] !== '') {
            return $strings[$key];
        }
        return $fallback !== '' ? $fallback : $key;
    }
}

/* -------------------------------------------------------------------------
 * PATHS, ESCAPING, BASIC PAGE INFO
 * ---------------------------------------------------------------------- */

if (!function_exists('bs5_e')) {
    function bs5_e($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('bs5_theme_url')) {
    function bs5_theme_url()
    {
        return function_exists('get_theme_url') ? rtrim(get_theme_url(false), '/') : '';
    }
}

if (!function_exists('bs5_theme_file')) {
    // Theme file URL with a cache-busting version.
    function bs5_theme_file($relative)
    {
        $relative = ltrim((string) $relative, '/');
        $absolute = __DIR__ . '/' . $relative;
        $version = is_file($absolute) ? '?v=' . filemtime($absolute) : '';
        return bs5_theme_url() . '/' . $relative . $version;
    }
}

if (!function_exists('bs5_slug')) {
    function bs5_slug()
    {
        $slug = function_exists('get_page_slug') ? (string) get_page_slug(false) : '';
        return $slug === '' ? 'index' : $slug;
    }
}

if (!function_exists('bs5_is_home')) {
    function bs5_is_home()
    {
        $slug = bs5_slug();
        return $slug === 'index' || $slug === '';
    }
}

if (!function_exists('bs5_template_name')) {
    function bs5_template_name()
    {
        global $template_file;
        $name = isset($template_file) ? basename((string) $template_file, '.php') : 'template';
        return $name === '' ? 'template' : $name;
    }
}

if (!function_exists('bs5_is_admin')) {
    function bs5_is_admin()
    {
        return function_exists('is_logged_in') ? (bool) is_logged_in() : false;
    }
}

/* -------------------------------------------------------------------------
 * NAVIGATION
 * ---------------------------------------------------------------------- */

if (!function_exists('bs5_menu_flat')) {
    // Flat menu list without private or hidden pages.
    function bs5_menu_flat()
    {
        static $items = null;
        if ($items !== null) {
            return $items;
        }
        $items = [];
        if (!function_exists('menu_data')) {
            return $items;
        }
        $data = menu_data();
        if (!is_array($data)) {
            return $items;
        }
        foreach ($data as $page) {
            if ((string) $page['menu_status'] !== 'Y') {
                continue;
            }
            if ((string) $page['private'] === 'Y' && !bs5_is_admin()) {
                continue;
            }
            $items[] = [
                'slug'  => (string) $page['slug'],
                'title' => (string) $page['title'],
                'label' => trim((string) $page['menu_text']) !== '' ? trim((string) $page['menu_text']) : (string) $page['title'],
                'url'   => (string) $page['url'],
                'parent'=> trim((string) $page['parent_slug']),
            ];
        }
        return $items;
    }
}

if (!function_exists('bs5_menu_branch')) {
    function bs5_menu_branch(array $items, $parent, $depth = 0)
    {
        $out = [];
        if ($depth > 4) {
            return $out;
        }
        foreach ($items as $item) {
            if ($item['parent'] !== $parent) {
                continue;
            }
            $children = bs5_menu_branch($items, $item['slug'], $depth + 1);
            $out[] = [
                'slug'     => $item['slug'],
                'title'    => $item['title'],
                'label'    => $item['label'],
                'url'      => $item['url'],
                'children' => $children,
            ];
        }
        return $out;
    }
}

if (!function_exists('bs5_menu_tree')) {
    function bs5_menu_tree()
    {
        static $tree = null;
        if ($tree !== null) {
            return $tree;
        }
        $flat = bs5_menu_flat();
        foreach ($flat as $index => $item) {
            if ($item['parent'] === '' || $item['parent'] === '0') {
                $flat[$index]['parent'] = '';
            }
        }
        $tree = bs5_menu_branch($flat, '');
        return $tree;
    }
}

if (!function_exists('bs5_url_for_slug')) {
    function bs5_url_for_slug($slug)
    {
        foreach (bs5_menu_flat() as $item) {
            if ($item['slug'] === $slug) {
                return $item['url'];
            }
        }
        return function_exists('find_url') ? find_url($slug, '', 'relative') : '#';
    }
}

if (!function_exists('bs5_nav_is_active')) {
    function bs5_nav_is_active(array $item, $current)
    {
        if ($item['slug'] === $current) {
            return true;
        }
        foreach ($item['children'] as $child) {
            if (bs5_nav_is_active($child, $current)) {
                return true;
            }
        }
        return false;
    }
}

if (!function_exists('bs5_nav_list')) {
    /**
     * Renders a Bootstrap navigation list.
     *
     * @param array  $items    menu branches
     * @param string $current  current page slug
     * @param bool   $offcanvas whether the list sits in the side drawer
     * @param int    $depth    nesting level
     */
    function bs5_nav_list(array $items, $current, $offcanvas = false, $depth = 0)
    {
        if (!$items) {
            return '';
        }

        $listClass = $depth === 0 ? 'navbar-nav ' . ($offcanvas ? 'navbar-nav--drawer' : 'align-items-lg-center') : 'dropdown-menu';

        $html = '<ul class="' . $listClass . '">';
        foreach ($items as $item) {
            $active = bs5_nav_is_active($item, $current);
            $hasChildren = !empty($item['children']);
            $label = bs5_e($item['label']);
            $url = bs5_e($item['url']);

            if ($depth === 0) {
                if (!$hasChildren) {
                    $html .= '<li class="nav-item">';
                    $html .= '<a class="nav-link' . ($active ? ' active" aria-current="page' : '') . '" href="' . $url . '">' . $label . '</a>';
                    $html .= '</li>';
                } else {
                    $html .= '<li class="nav-item dropdown has-children d-flex flex-wrap align-items-center">';
                    $html .= '<a class="nav-link' . ($active ? ' active' : '') . '" href="' . $url . '">' . $label . '</a>';
                    $html .= '<a class="nav-link nav-caret dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">';
                    $html .= '<span class="visually-hidden">' . bs5_e(bs5_str('expand', 'Expand submenu')) . '</span></a>';
                    $html .= bs5_nav_list($item['children'], $current, $offcanvas, 1);
                    $html .= '</li>';
                }
                continue;
            }

            // Level 1 and deeper: dropdown items.
            if ($depth === 1) {
                if (!$hasChildren) {
                    $html .= '<li><a class="dropdown-item' . ($active ? ' active' : '') . '" href="' . $url . '">' . $label . '</a></li>';
                } else {
                    $html .= '<li class="dropend">';
                    $html .= '<a class="dropdown-item dropdown-toggle' . ($active ? ' active' : '') . '" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">' . $label . '</a>';
                    $html .= bs5_nav_list($item['children'], $current, $offcanvas, 2);
                    $html .= '</li>';
                }
                continue;
            }

            $html .= '<li><a class="dropdown-item dropdown-item--deep' . ($active ? ' active' : '') . '" href="' . $url . '">' . $label . '</a></li>';
        }
        $html .= '</ul>';

        return $html;
    }
}

if (!function_exists('bs5_nav_style')) {
    function bs5_nav_style()
    {
        $style = (string) bs5_opt('nav_style', 'classic');
        return in_array($style, ['classic', 'centered', 'split', 'minimal'], true) ? $style : 'classic';
    }
}

if (!function_exists('bs5_half_items')) {
    function bs5_half_items(array $items)
    {
        $half = (int) ceil(count($items) / 2);
        return [array_slice($items, 0, $half), array_slice($items, $half)];
    }
}

if (!function_exists('bs5_cta_url')) {
    function bs5_cta_url()
    {
        $cta = bs5_opt('nav_cta', []);
        $url = isset($cta['url']) ? trim((string) $cta['url']) : '';
        return $url !== '' ? $url : bs5_contact_url();
    }
}

/* -------------------------------------------------------------------------
 * CONTACT
 * ---------------------------------------------------------------------- */

if (!function_exists('bs5_contact_url')) {
    function bs5_contact_url()
    {
        $data = menu_data('contact');
        if (is_array($data) && !empty($data['url'])) {
            return (string) $data['url'];
        }
        foreach (bs5_menu_flat() as $item) {
            if ($item['slug'] === 'contact' || $item['slug'] === 'kontakt') {
                return $item['url'];
            }
        }
        return function_exists('get_site_url') ? get_site_url(false) : '/';
    }
}

if (!function_exists('bs5_contact')) {
    function bs5_contact($key, $fallback = '')
    {
        $data = bs5_opt('contact', []);
        $value = is_array($data) && isset($data[$key]) ? trim((string) $data[$key]) : '';
        return $value !== '' ? $value : $fallback;
    }
}

/* -------------------------------------------------------------------------
 * ICONS (inline SVG, no external libraries)
 * ---------------------------------------------------------------------- */

if (!function_exists('bs5_icon')) {
    function bs5_icon($name, $size = 24, $class = '')
    {
        $paths = [
            'sun'        => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>',
            'moon'       => '<path d="M21 12.8A8.5 8.5 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z"/>',
            'arrow-right'=> '<path d="M4 12h15M13 6l6 6-6 6"/>',
            'arrow-up'   => '<path d="M12 20V5M6 11l6-6 6 6"/>',
            'check'      => '<path d="M20 6 9 17l-5-5"/>',
            'layers'     => '<path d="m12 3 9 5-9 5-9-5 9-5Z"/><path d="m3 13 9 5 9-5"/>',
            'bolt'       => '<path d="M13 2 4 14h6l-1 8 9-12h-6l1-8Z"/>',
            'shield'     => '<path d="M12 3l8 3v6c0 5-3.5 8-8 10-4.5-2-8-5-8-10V6l8-3Z"/><path d="m9 12 2 2 4-4"/>',
            'users'      => '<circle cx="9" cy="8" r="3.2"/><path d="M3 20c0-3.3 2.7-5.5 6-5.5s6 2.2 6 5.5"/><path d="M16 5.5a3.2 3.2 0 0 1 0 6.2M18 20c0-2.6-.8-4.4-2.3-5.6"/>',
            'star'       => '<path d="m12 3 2.9 5.9 6.5.9-4.7 4.6 1.1 6.5-5.8-3.1-5.8 3.1 1.1-6.5L2.6 9.8l6.5-.9L12 3Z"/>',
            'grid'       => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>',
            'envelope'   => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3.5 7 8.5 6 8.5-6"/>',
            'phone'      => '<path d="M6.5 3h3l1.5 4-2 1.5a12 12 0 0 0 6.5 6.5L17 13l4 1.5v3a2 2 0 0 1-2.2 2A16.5 16.5 0 0 1 4 5.2 2 2 0 0 1 6 3Z"/>',
            'pin'        => '<path d="M12 21s7-6 7-11a7 7 0 1 0-14 0c0 5 7 11 7 11Z"/><circle cx="12" cy="10" r="2.6"/>',
            'clock'      => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5.5l3.5 2"/>',
            'menu'       => '<path d="M4 7h16M4 12h16M4 17h16"/>',
            'close'      => '<path d="M6 6l12 12M18 6 6 18"/>',
            'chevron'    => '<path d="m6 9 6 6 6-6"/>',
        ];

        $body = isset($paths[$name]) ? $paths[$name] : $paths['check'];
        $classAttr = $class !== '' ? ' ' . bs5_e($class) : '';

        return '<svg class="bs5-icon' . $classAttr . '" width="' . (int) $size . '" height="' . (int) $size
            . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"'
            . ' stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">'
            . $body . '</svg>';
    }
}

/* -------------------------------------------------------------------------
 * PAGE CONTENT AND CARDS
 * ---------------------------------------------------------------------- */

if (!function_exists('bs5_page_xml')) {
    function bs5_page_xml($slug)
    {
        if (!defined('GSDATAPAGESPATH')) {
            return null;
        }
        $slug = preg_replace('/[^a-z0-9\-_]/i', '', (string) $slug);
        $file = GSDATAPAGESPATH . $slug . '.xml';
        if ($slug === '' || !is_file($file)) {
            return null;
        }
        $xml = @simplexml_load_file($file);
        return $xml ?: null;
    }
}

if (!function_exists('bs5_excerpt')) {
    function bs5_excerpt($text, $length = 150)
    {
        $text = strip_tags((string) $text);
        $text = html_entity_decode($text, ENT_QUOTES, 'UTF-8');
        $text = trim(preg_replace('/\s+/u', ' ', $text));
        if ($text === '') {
            return '';
        }
        if (function_exists('mb_strlen') && mb_strlen($text, 'UTF-8') > $length) {
            $cut = mb_substr($text, 0, $length, 'UTF-8');
            $space = mb_strrpos($cut, ' ', 0, 'UTF-8');
            if ($space !== false && $space > $length * 0.6) {
                $cut = mb_substr($cut, 0, $space, 'UTF-8');
            }
            return rtrim($cut, " ,.;:") . '…';
        }
        return $text;
    }
}

if (!function_exists('bs5_page_excerpt')) {
    function bs5_page_excerpt($slug, $length = 150)
    {
        $xml = bs5_page_xml($slug);
        if (!$xml) {
            return '';
        }
        $content = (string) $xml->content;
        if (function_exists('strip_decode')) {
            $content = strip_decode($content);
        }
        return bs5_excerpt($content, $length);
    }
}

if (!function_exists('bs5_cards')) {
    /**
     * Page cards taken from the menu (for home page templates).
     *
     * @param int    $limit   number of cards
     * @param array  $exclude slugs to skip
     * @param string $parent  '' = top level, otherwise the parent slug
     */
    function bs5_cards($limit = 6, array $exclude = [], $parent = '')
    {
        $current = bs5_slug();
        $exclude = array_merge($exclude, [$current]);
        $cards = [];

        if ($parent === '') {
            $items = bs5_menu_tree();
        } else {
            $items = [];
            foreach (bs5_menu_flat() as $item) {
                if ($item['parent'] === $parent) {
                    $item['children'] = [];
                    $items[] = $item;
                }
            }
        }

        foreach ($items as $item) {
            if (in_array($item['slug'], $exclude, true)) {
                continue;
            }
            if ((string) $item['slug'] === 'index' || (string) $item['slug'] === '404') {
                continue;
            }
            $cards[] = [
                'title' => $item['title'],
                'label' => $item['label'],
                'url'   => $item['url'],
                'text'  => bs5_page_excerpt($item['slug'], 130),
                'count' => isset($item['children']) ? count($item['children']) : 0,
            ];
            if (count($cards) >= $limit) {
                break;
            }
        }

        return $cards;
    }
}

if (!function_exists('bs5_child_pages')) {
    function bs5_child_pages($slug = '', $limit = 8)
    {
        $slug = $slug !== '' ? $slug : bs5_slug();
        $out = [];
        foreach (bs5_menu_flat() as $item) {
            if ($item['parent'] === $slug) {
                $out[] = [
                    'label' => $item['label'],
                    'url'   => $item['url'],
                    'text'  => bs5_page_excerpt($item['slug'], 100),
                ];
                if (count($out) >= $limit) {
                    break;
                }
            }
        }
        return $out;
    }
}

/* -------------------------------------------------------------------------
 * BREADCRUMBS
 * ---------------------------------------------------------------------- */

if (!function_exists('bs5_breadcrumbs')) {
    function bs5_breadcrumbs()
    {
        if (!bs5_opt('breadcrumbs', true) || bs5_is_home()) {
            return '';
        }
        global $pagesArray;
        $chain = [];
        $slug = bs5_slug();
        $guard = 0;
        while ($slug !== '' && isset($pagesArray[$slug]) && $guard++ < 12) {
            $page = $pagesArray[$slug];
            $url = isset($page['url']) ? (string) $page['url'] : $slug;
            $parent = isset($page['parent']) ? (string) $page['parent'] : '';
            $chain[] = [
                'title' => isset($page['title']) ? (string) $page['title'] : $slug,
                'url'   => function_exists('find_url') ? find_url($url, $parent) : '#',
            ];
            if ($url === 'index') {
                break;
            }
            $slug = $parent;
        }
        if (!$chain) {
            return '';
        }
        $chain = array_reverse($chain);

        $homeUrl = function_exists('get_site_url') ? get_site_url(false) : '/';
        $html = '<nav class="bs5-breadcrumbs" aria-label="' . bs5_e(bs5_str('breadcrumb', 'Breadcrumb')) . '"><ol class="breadcrumb mb-0">';
        $html .= '<li class="breadcrumb-item"><a href="' . bs5_e($homeUrl) . '">' . bs5_e(bs5_str('home', 'Home')) . '</a></li>';
        $last = count($chain) - 1;
        foreach ($chain as $index => $crumb) {
            if ($index === $last) {
                $html .= '<li class="breadcrumb-item active" aria-current="page">' . bs5_e($crumb['title']) . '</li>';
            } elseif ($crumb['title'] !== '') {
                $html .= '<li class="breadcrumb-item"><a href="' . bs5_e($crumb['url']) . '">' . bs5_e($crumb['title']) . '</a></li>';
            }
        }
        $html .= '</ol></nav>';
        return $html;
    }
}

/* -------------------------------------------------------------------------
 * HELPER CLASSES
 * ---------------------------------------------------------------------- */

if (!function_exists('bs5_container_class')) {
    function bs5_container_class()
    {
        $width = (string) bs5_opt('container', 'default');
        if ($width === 'wide') {
            return 'container-xxl';
        }
        if ($width === 'narrow') {
            return 'container bs5-container-narrow';
        }
        return 'container';
    }
}

if (!function_exists('bs5_content_class')) {
    function bs5_content_class()
    {
        return 'bs5-content';
    }
}

if (!function_exists('bs5_body_classes')) {
    function bs5_body_classes()
    {
        $classes = [
            'bs5-theme',
            'nav-' . bs5_nav_style(),
            'tpl-' . bs5_template_name(),
            'page-' . bs5_slug(),
        ];
        if (bs5_opt('nav_sticky', true)) {
            $classes[] = 'has-sticky-header';
        }
        $classes[] = 'radius-' . preg_replace('/[^a-z]/', '', (string) bs5_opt('radius', 'lg'));
        return implode(' ', $classes);
    }
}

if (!function_exists('bs5_year')) {
    function bs5_year()
    {
        $custom = trim((string) bs5_opt('copyright', ''));
        return $custom !== '' ? $custom : date('Y');
    }
}

if (!function_exists('bs5_asset_urls')) {
    function bs5_asset_urls()
    {
        if ((string) bs5_opt('bootstrap', 'local') === 'cdn') {
            return [
                'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css',
                'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js',
            ];
        }
        return [
            bs5_theme_file('vendor/bootstrap.min.css'),
            bs5_theme_file('vendor/bootstrap.bundle.min.js'),
        ];
    }
}

/* -------------------------------------------------------------------------
 * TEMPLATE PARTS AND BUTTONS
 * ---------------------------------------------------------------------- */

if (!function_exists('bs5_part')) {
    function bs5_part($name, array $vars = [])
    {
        $file = __DIR__ . '/parts/' . basename((string) $name) . '.php';
        if (!is_file($file)) {
            return;
        }
        extract($vars, EXTR_SKIP);
        include $file;
    }
}

if (!function_exists('bs5_buttons_html')) {
    function bs5_buttons_html(array $buttons, $size = '')
    {
        $styleMap = [
            'accent'  => 'btn-accent',
            'outline' => 'btn-outline-accent',
            'ghost'   => 'btn-ghost',
            'soft'    => 'btn-soft',
        ];
        $html = '';
        foreach ($buttons as $button) {
            $label = isset($button['label']) ? trim((string) $button['label']) : '';
            if ($label === '') {
                continue;
            }
            $url = isset($button['url']) && trim((string) $button['url']) !== ''
                ? (string) $button['url']
                : bs5_contact_url();
            $style = isset($button['style']) && isset($styleMap[$button['style']]) ? $styleMap[$button['style']] : 'btn-accent';
            $classes = 'btn ' . $style . ($size !== '' ? ' btn-' . $size : '');
            $html .= '<a class="' . bs5_e($classes) . '" href="' . bs5_e($url) . '">' . bs5_e($label) . '</a>';
        }
        return $html;
    }
}

if (!function_exists('bs5_hero_headline')) {
    function bs5_hero_headline()
    {
        $custom = trim((string) bs5_opt('hero_heading', ''));
        return $custom !== '' ? $custom : get_page_clean_title(false);
    }
}

if (!function_exists('bs5_hero_lead')) {
    function bs5_hero_lead($length = 220)
    {
        $custom = trim((string) bs5_opt('hero_lead', ''));
        if ($custom !== '') {
            return $custom;
        }
        $tagline = trim((string) bs5_opt('tagline', ''));
        $excerpt = bs5_page_excerpt(bs5_slug(), $length);
        if ($tagline !== '' && $excerpt !== '') {
            return $tagline . ' ' . $excerpt;
        }
        return $tagline !== '' ? $tagline : $excerpt;
    }
}
