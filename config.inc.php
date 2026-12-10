<?php if (!defined('IN_GS')) { die('You cannot load this page directly.'); }
/**
 * BS5 UNIVERSAL THEME SETTINGS - GetSimple CMS CE
 *
 * This is the only file you need to edit to change the look and behaviour
 * of the theme. Every option is optional: if you leave one out, the default
 * value is used. The theme is English by default, so all visible labels live
 * in the 'strings' array at the bottom - translate them for another language.
 *
 * With the SimplePress plugin active, the main options below can also be set
 * in its theme settings and visual customizer; saved values win over this file.
 * Everything not exposed there keeps the value written here.
 */

return [

    /* ---------------------------------------------------------------
     * COLOURS AND APPEARANCE
     * --------------------------------------------------------------- */

    // Default colour mode: 'auto' (follow the system), 'light' or 'dark'.
    // Visitors can always switch it with the button in the header.
    'color_mode' => 'auto',

    // Accent colour (buttons, links, icons). One colour is enough.
    'accent' => '#3b5bdb',

    // Accent colour in dark mode (usually a lighter shade).
    'accent_dark' => '#8da2fb',

    // Content width: 'default' (1140px), 'wide' (1320px), 'narrow' (960px).
    'container' => 'default',

    // Corner rounding for cards and buttons: 'sm', 'md', 'lg', 'xl'.
    'radius' => 'lg',

    // Bootstrap source: 'local' (file inside the theme, works offline) or 'cdn'.
    'bootstrap' => 'local',

    /* ---------------------------------------------------------------
     * NAVIGATION
     * --------------------------------------------------------------- */

    // Navigation style: 'classic' | 'centered' | 'split' | 'minimal'.
    //   classic  - logo on the left, menu on the right
    //   centered - logo in the middle, menu on a second row
    //   split    - menu split into two halves around the logo
    //   minimal  - logo and menu button only (side drawer)
    'nav_style' => 'classic',

    // Keep the header pinned while scrolling.
    'nav_sticky' => true,

    // Call-to-action button in the header. Empty 'url' = contact page.
    'nav_cta' => ['label' => 'Contact', 'url' => '', 'enabled' => true],

    /* ---------------------------------------------------------------
     * BRAND / LOGO
     * --------------------------------------------------------------- */

    // Logo text. Empty = site name from the GetSimple settings.
    'logo_text' => '',

    // Logo image, e.g. 'images/logo.svg' (relative to the theme folder).
    'logo_image' => '',

    // Short line under the name in the header. Empty = hidden.
    'tagline' => '',

    /* ---------------------------------------------------------------
     * HOME PAGE (templates: home-hero, home-split, home-cards)
     * --------------------------------------------------------------- */

    // Hero heading. Empty = page title.
    'hero_heading' => '',

    // Hero subheading. Empty = the tagline from BRAND, then the page excerpt.
    'hero_lead' => '',

    // Hero buttons: label, link (empty = contact page), style: 'accent', 'outline', 'ghost'.
    'hero_buttons' => [
        ['label' => 'See our work', 'url' => '', 'style' => 'accent'],
        ['label' => 'Get in touch', 'url' => '', 'style' => 'outline'],
    ],

    // Image on the right side of the hero (home-split and home-hero).
    'hero_image' => 'images/hero.svg',

    // Three highlights under the hero. Icons: 'layers', 'bolt', 'shield', 'users', 'star', 'check'.
    // An empty array hides the section.
    'features' => [
        ['icon' => 'layers', 'title' => 'Clear structure', 'text' => 'Change the title, text and icon in the theme config file.'],
        ['icon' => 'bolt', 'title' => 'Fast to launch', 'text' => 'Bootstrap 5 served locally, no external dependencies and no jQuery.'],
        ['icon' => 'shield', 'title' => 'Accessible', 'text' => 'Contrast, keyboard support, visible focus and reduced motion support.'],
    ],

    // Section with page cards (menu entries). Number of cards.
    'home_cards_limit' => 6,

    // Call-to-action band at the bottom of the home page.
    'cta' => [
        'enabled' => true,
        'title' => 'Have a project in mind?',
        'text' => 'Tell us a few words about it and we will get back with a proposal.',
        'label' => 'Start the conversation',
        'url' => '',
    ],

    /* ---------------------------------------------------------------
     * FOOTER AND EXTRAS
     * --------------------------------------------------------------- */

    // Short description in the footer.
    'footer_note' => '',

    // Contact details shown in the footer and on the contact page.
    'contact' => [
        'email' => '',
        'phone' => '',
        'address' => '',
        'hours' => '',
        'map_url' => '',
    ],

    // "Back to top" button.
    'back_to_top' => true,

    // Breadcrumbs above the content.
    'breadcrumbs' => true,

    // "Powered by GetSimple CMS" link in the footer.
    'credits' => true,

    // Footer year. Empty = current year.
    'copyright' => '',

    /* ---------------------------------------------------------------
     * INTERFACE STRINGS
     * Translate these for a site in another language.
     * --------------------------------------------------------------- */

    'strings' => [
        'skip'         => 'Skip to content',
        'menu'         => 'Menu',
        'open_menu'    => 'Open menu',
        'close'        => 'Close',
        'expand'       => 'Expand submenu',
        'home'         => 'Home',
        'theme_light'  => 'Switch to light mode',
        'theme_dark'   => 'Switch to dark mode',
        'back_to_top'  => 'Back to top',
        'read_more'    => 'Read more',
        'pages'        => 'Explore more',
        'contact'      => 'Contact',
        'contact_title'=> 'Let us talk',
        'contact_text' => 'Easiest way: a short message with what you need.',
        'email'        => 'Email',
        'phone'        => 'Phone',
        'address'      => 'Address',
        'hours'        => 'Hours',
        'email_us'     => 'Send a message',
        'call_us'      => 'Call us',
        'updated'      => 'Updated',
        'empty'        => 'This page has no content yet. Add it in the GetSimple admin.',
        'breadcrumb'   => 'Breadcrumb',
        'navigation'   => 'Primary menu',
    ],
];
