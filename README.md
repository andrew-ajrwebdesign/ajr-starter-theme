# AJR Starter Theme

The theme half of the AJR Starter Kit: a full-site-editing WordPress block theme scaffold. `theme.json` is the design system, every section is a real core block, and the client can edit everything in the Site Editor. It pairs with [AJR Starter Core](https://github.com/andrew-ajrwebdesign/ajr-starter-core), the plugin that holds everything which must survive a theme change.

[![Try it in WordPress Playground](https://img.shields.io/badge/Try%20it-WordPress%20Playground-3858e9?logo=wordpress)](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/andrew-ajrwebdesign/ajr-starter-theme/main/blueprint.json)

The Playground link installs this theme and the core plugin from GitHub into a throwaway WordPress in your browser. It opens on a sample home page for a made-up joinery firm, and you are logged in, so you can edit it. Nothing to install.

![The sample home page: a large headline over photos of a door, a window, a staircase and shelves](.github/screenshots/front.webp)

## The rules it is built on

1. **`theme.json` is the design system.** Colours, type scale, spacing and layout widths are tokens there: an 8-colour palette, 2 font families, 7 font sizes and 7 spacing steps. The stylesheets are small and hold only what `theme.json` can't express. Colours are never hex in CSS. They come through `var(--wp--preset--color--*)` or a `color-mix()` derived from a token.
2. **Real blocks only.** Every section is core block markup that opens and edits in the Site Editor. There are no shortcodes, no HTML blobs in Custom HTML blocks and no PHP-rendered layout. Core blocks come first; a custom block is an explicit decision and lives in the core plugin, so it survives a theme change.
3. **Patterns hold content, templates hold structure.** Templates are thin and compose patterns. Copy of any kind lives in a pattern as block content, so it can be translated and edited, and is never a string baked into a template.
4. **Semantic landmarks from block settings.** `<header>`, `<main>`, `<footer>` and `<article>` come from template-part and Group `tagName` settings rather than wrapper HTML. Every group carries a `metadata.name`, so the List View says "Post" or "Site header" instead of "Group".
5. **Editor parity.** The editor loads the same styles as the front end, so what the client sees while editing is what ships.
6. **Nothing typed twice.** The asset version is read from the `style.css` header, and the copyright year is rendered. A value that is typed twice drifts out of sync.

## What is in it

```
theme.json          the design tokens and element/block styles
templates/          index, single, page, archive, search, 404
parts/              header, footer
patterns/           home page sections, nav, blog list, single post, 404 content, footer content
assets/css/         app.css (site-wide) and sections.css (home page sections)
assets/fonts/       Archivo, one variable font file, hosted with the theme
assets/images/      sample photos for the section patterns
inc/                sizes and srcset for the sample photos
functions.php       setup: styles, font preload, pattern categories, version from the header
```

### Home page sections

Each section is its own pattern, made of core blocks. Insert them one at a time, or insert "Home page, all sections".

| Pattern | What it is |
|---|---|
| `home-hero` | One headline, four linked photos and an offer with a button |
| `home-services` | Four services beside a tall photo |
| `home-work` | Three finished jobs: the problem, the work, the result |
| `home-testimonial` | One customer quote in large lettering |
| `faq-list` | Five questions that open and close, using the core Details block |
| `contact-details` | A call to action, a phone panel and an email panel |

There is no contact form. A form handles what people type, so it belongs in a plugin.

The firm, its contact details and its review are sample content. The photos are CC0 and the font is under the Open Font License: see [CREDITS.md](CREDITS.md).

## Starting a project from it

1. Copy the repo (use it as a template, or `git clone` and then delete `.git`).
2. Rename it with these six replacements, in this order, then rename the folder:

   | Find | Replace with | What it is |
   |---|---|---|
   | `AJR Starter Theme` | `Acme` | the `style.css` header |
   | `ajr-starter-theme` | `acme` | text domain, folder, pattern slugs |
   | `ajr_starter_theme` | `acme_theme` | **underscore form**: PHP variables |
   | `AJR_STARTER_THEME` | `ACME_THEME` | PHP constants |
   | `AJR\StarterTheme` | `Acme\Theme` | PHP namespace |
   | `ajr-` | `acme-` | what is left: CSS classes and variables, pattern categories |

   A hyphen-based find-and-replace misses the other forms, so check them all afterwards:

   ```bash
   grep -rnE 'ajr-|ajr_|AJR_|AJR.StarterTheme' --exclude-dir=.git .
   ```

3. After renaming:
   - Set the palette, fonts and spacing in `theme.json`. Don't change them in CSS.
   - Replace `screenshot.jpg` (1200×900) and `assets/favicon.svg`.
   - Put your own photos in the section patterns, or delete the patterns you don't use. `home-hero`, `home-services`, `home-work` and `faq-list` point at the sample photos. Then delete `assets/images/`, `inc/sample-images.php` and its `require_once` line in `functions.php`.
   - Replace the sample phone number and links in `patterns/nav-sections.php`, or delete that file.
   - Install and rename [AJR Starter Core](https://github.com/andrew-ajrwebdesign/ajr-starter-core) the same way.
   - Build new sections as patterns in `patterns/`, and keep templates composing them.

## Development

```bash
composer install
composer phpcs     # WordPress Coding Standards (phpcs.xml)
```

CI runs PHPCS, a PHP syntax check and JSON validation of `theme.json` and `blueprint.json` on every push and pull request.

Requires WordPress 6.7+ and PHP 8.1+.

## License

GPL-2.0-or-later. See [LICENSE](LICENSE).

Built by [AJR Web Design](https://ajrwebdesign.com).
