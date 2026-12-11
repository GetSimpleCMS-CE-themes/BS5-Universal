# BS5 Universal

A universal, responsive theme for **GetSimple CMS CE**, built on **Bootstrap 5.3**.
Light and dark mode, four navigation styles, three home page layouts and four page layouts.
No jQuery and no external libraries: Bootstrap ships inside `vendor/`, so the site also works offline.

## Highlights

- **Light and dark mode**: header switch, the choice is remembered in the browser, defaults to the system setting. No flash while loading.
- **Four navigation styles**: classic, centred, split and minimal (side drawer).
- **Three home pages**: large hero with an image, split layout, centred hero with a card grid.
- **Four page layouts**: article with a right sidebar, sidebar on the left, narrow reading column, full width.
- **Everything configurable** in a single file, `config.inc.php`: accent colour, logo, hero copy, highlights, footer, contact details. With the SimplePress plugin the main options also appear in its visual customizer.
- **Page cards generated from the menu**: add a page in the admin and it appears in navigation, footer and home page cards.
- **Accessible**: visible focus, keyboard support, skip link, reduced motion support, contrast in both modes.
- **Zero dependencies**: Bootstrap 5.3.3 locally, icons as inline SVG. Optional CDN with one setting.

## Installation

1. Copy the theme folder (downloaded here as `BS5-Universal`) into the `theme/` directory of your GetSimple install.
2. In the admin open **Themes** and activate **BS5 Universal**.
3. Open `theme/BS5-Universal/config.inc.php` and fill in the site name, copy and contact details.
4. Create pages and pick a template in the **Template** field of each page.

You can also download the ZIP and extract it directly inside `theme/`. The folder name can be anything as long as it stays consistent.

Requirements: GetSimple CMS CE 3.3+, PHP 7.4 or newer. Tested on PHP 8.5.

## Page templates

| Template | Use it for |
| --- | --- |
| `template.php` | default: content plus a sidebar on the right |
| `page-sidebar-left.php` | content with the sidebar on the left |
| `page-centered.php` | narrow column, centred title, for reading |
| `page-fullwidth.php` | full width: galleries, tables, maps |
| `contact.php` | contact cards (email, phone, address, hours) plus content and a map |
| `home-hero.php` | home page: hero with image, highlights, page cards, CTA |
| `home-split.php` | home page: split layout, highlights on a tinted band, cards, CTA |
| `home-cards.php` | home page: centred hero, page cards, CTA |

Set the home page in GetSimple as the page with the `index` slug and assign one of the `home-*.php` templates.
You can keep the other two as drafts and swap them whenever you want a different layout.

## Theme settings

Everything lives in `config.inc.php`. Every option is optional.
When SimplePress is active, values saved there win; see [SimplePress integration](#simplepress-integration).

| Option | Default | Meaning |
| --- | --- | --- |
| `color_mode` | `auto` | `auto`, `light` or `dark` |
| `accent` | `#3b5bdb` | accent colour (buttons, links, icons) |
| `accent_dark` | `#8da2fb` | accent colour in dark mode |
| `container` | `default` | `default`, `wide` or `narrow` |
| `radius` | `lg` | corner rounding: `sm`, `md`, `lg`, `xl` |
| `bootstrap` | `local` | `local` (offline) or `cdn` |
| `nav_style` | `classic` | `classic`, `centered`, `split`, `minimal` |
| `nav_sticky` | `true` | pinned header |
| `nav_cta` | Contact | header button: `label`, `url`, `enabled` |
| `logo_text` | empty | logo text instead of the site name |
| `logo_image` | empty | e.g. `images/logo.svg` |
| `tagline` | empty | small line under the name in the header |
| `hero_heading` | empty | hero heading (empty = page title) |
| `hero_lead` | empty | hero subheading |
| `hero_buttons` | 2 buttons | label, link, style: `accent`, `outline`, `ghost`, `soft` |
| `hero_image` | `images/hero.svg` | hero image (empty = decorative panel) |
| `features` | 3 items | array of `icon`, `title`, `text`; empty array hides the section |
| `home_cards_limit` | `6` | number of page cards on the home page |
| `cta` | enabled | CTA band: `enabled`, `title`, `text`, `label`, `url` |
| `footer_note` | empty | short description in the footer |
| `contact` | empty | `email`, `phone`, `address`, `hours`, `map_url` |
| `back_to_top` | `true` | back to top button |
| `breadcrumbs` | `true` | breadcrumbs above the content |
| `credits` | `true` | GetSimple CMS link in the footer |
| `copyright` | empty | text instead of the year |
| `strings` | English | all interface labels, translate them for another language |

Icons available in `features`: `layers`, `bolt`, `shield`, `users`, `star`, `grid`, `check`.
An unknown icon name falls back to a default icon, so nothing disappears.

## SimplePress integration

If the [SimplePress](https://github.com/GetSimpleCMS-CE-plugins/plugin-SimplePress) plugin is active,
the most useful theme options move to **SimplePress → Theme** and to the visual customizer,
so you can change them without editing files. The theme works exactly the same without the plugin.

How it works:

- Values saved in SimplePress win over `config.inc.php`; everything you do not change keeps the file value.
- The customizer preview, live preview and per-theme storage are handled by the plugin.
- The theme calls the standard hooks `theme-header` and `theme-footer`, so the plugin's custom CSS,
  front-end admin bar and customizer iframe work on every page.
- The logo image and hero image accept a media library file or a theme path such as `images/logo.svg`.

Editable in the customizer:

| Section | Options |
| --- | --- |
| Appearance | colour mode, accent colour (light and dark), content width, corner rounding, navigation style, pinned header |
| Branding | logo text, logo image, tagline, header button label and visibility |
| Home page | hero heading, hero subheading, hero image, number of page cards, CTA visibility, heading, text and button label |
| Footer and contact | footer description, email, phone, address, opening hours, map URL, copyright text, credits, back to top, breadcrumbs |

Still file-only on purpose: `features`, `hero_buttons` and the `strings` array (list and array fields
are quicker to edit in a text file), plus `bootstrap` and the CTA and header button URLs.

Compatibility: tested with SimplePress 6.8.1 on GetSimple CMS CE 3.3 and PHP 8.5. Older SimplePress
versions without the customizer API are detected and ignored, so the theme keeps using `config.inc.php`.

### Changing the language

The theme is English by default. To run a site in another language, translate the values in the
`strings` array at the bottom of `config.inc.php`. Nothing else needs to change: page titles,
menu labels and content come from GetSimple, so they are already in your language.

## Navigation

- Menu entries come from pages with **Add to menu** checked.
- Order follows **Page order** in the page manager; nesting follows the **Parent** field.
- Private pages are hidden from visitors and visible only when signed in to the admin.
- Submenus support two levels; deeper entries are rendered as indented dropdown links.
- On phones the menu expands below the header; with `minimal` it slides in from the side.

## Content and styling

The GetSimple editor accepts HTML, so you can use Bootstrap classes inside page content:

```html
<div class="row g-4">
  <div class="col-md-6">…</div>
  <div class="col-md-6">…</div>
</div>
<p class="lead">A highlighted paragraph.</p>
<a class="btn btn-accent" href="#">A button</a>
```

The theme also styles plain elements: headings, lists, quotes, tables, code, images and videos.
Theme helper classes: `btn-accent`, `btn-outline-accent`, `btn-soft`, `btn-ghost`, `bs5-badge`, `bs5-card`, `bs5-section`, `bs5-content`.

## Contact page

The `contact.php` template shows cards from the `contact` section of `config.inc.php`. Empty fields are skipped.
`map_url` is the embed URL (for example "Share → Embed a map" from Google Maps); it loads only after scrolling.

The theme does not include its own message form. If you need one, use a form plugin and place its code in the content of the contact page.

## File structure

```
BS5-Universal/
├── config.inc.php      theme settings
├── functions.php       helper functions (bs5_ prefix)
├── header.inc.php      header and navigation
├── footer.inc.php      footer, scripts
├── template.php        default template
├── page-*.php          page templates
├── home-*.php          home page templates
├── contact.php         contact page
├── parts/              shared fragments (cards, sidebar, CTA, highlights)
├── css/style.css       theme styles
├── js/theme.js         mode switch, header shadow, back to top
├── images/hero.svg     default hero artwork
└── vendor/             Bootstrap 5.3.3 (CSS and JS)
```

## Tips

- **Your own colour**: change `accent` and `accent_dark`. Buttons, icons, section tints and the CTA band follow automatically.
- **Your own logo**: drop a file into `images/` and set `logo_image`.
- **More minimal**: empty the `features` array, set `cta.enabled` to `false` and remove the `tagline`.
- **A page outside the menu**: leave **Add to menu** unchecked and link it manually from the content.
- **Backups**: keep `config.inc.php` and the `images/` folder before updating the theme.

## Security and quality

- Every configuration string is escaped (`htmlspecialchars`).
- No database queries and no writes: the theme only reads GetSimple files.
  The only exception is reading its own settings through SimplePress when that plugin is active.
- No external requests when `bootstrap => local` (good for speed and privacy).
- Tested in Chromium and Firefox between 360 and 1440 px wide, light and dark.

## Preview images

`images/screenshot.png` is a 1280×840 capture of the demo home page.
`images/thumb.png` is the 704×576 catalogue thumbnail (11:9): the whole
screenshot scaled to 704 px wide, with the remaining height filled with the page
background, so nothing is cropped or stretched. It stays sharp on high-density
screens when a theme directory shows it around 350 px wide.

## Changelog

**1.1.0**

- SimplePress integration: 30 theme options in the SimplePress theme settings and customizer.
- `theme-header` and `theme-footer` hooks, so plugin custom CSS and the front-end admin bar work.
- Logo and hero images accept media library URLs as well as theme paths.

**1.0.0**

- First public release.

## License

Theme code: MIT. Bootstrap: MIT (Copyright The Bootstrap Authors).
The theme does not modify any GetSimple core files.
