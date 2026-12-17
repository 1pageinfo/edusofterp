# EdusoftERP website

Static marketing website for EdusoftERP (www.edusofterp.com). The `.html` files in the root are **generated** — do not edit them by hand.

## Editing pages

1. Edit the page source in `_build/pages/` (one `.php` file per page; sub-folders map to URL folders).
   - Shared header, footer, contact details, social links: `_build/lib.php` (`$C` array at the top).
   - Module list, integrations, blog post list (`posts()`), product-page and article templates: `_build/data.php`.
   - Reusable sections (bento grid, solution/role tabs, comparison table, timeline, security band, latest posts), SVG illustrations (`prod_art()`, `portal_mock()`, `cover_art()`) and the Help Center (`docs()`, `doc_page()`): `_build/sections.php`.
   - New blog post: add it to `posts()` in `data.php`, then create `_build/pages/blog_details/<slug>.php` calling `article()`.
   - New Help Center guide: add it to `docs()` in `sections.php`, then create `_build/pages/docs/<slug>.php` calling `doc_page()`.
2. Rebuild:

   ```
   C:\xampp\php\php.exe _build\build.php
   ```

   This regenerates every `.html` file, `sitemap.xml` and the site-search index `assets/search.json`.
3. When you change `assets/css/style.css` or `assets/js/site.js`, bump `VER` in `_build/lib.php` so browsers fetch the new file.

## Assets

- `assets/css/style.css` — the only stylesheet. Brand colours (from the logo) are CSS variables at the top: indigo `#3b44c4`, orange `#f96400`.
- `assets/js/site.js` — the only script (menu, mega-menu, site search with Ctrl+K, tabs, blog filter, enquiry forms, cookie notice, hero slider). No libraries.
- `assets/icons.svg` — icon source. Pages embed only the icons they use as an inline sprite; call `i('name')` in page sources.
- `assets/img/edu-art.svg`, `edu-art-light.svg` — outlined education line-art backgrounds (`.art` sections, hero, CTA).
- `assets/img/` — WebP photos that are genuine (client logos, testimonials, founder, letters, devices). Product visuals and blog covers are drawn in SVG/HTML.

## Forms

Enquiry, demo, partner and support forms open WhatsApp (+91 98707 86783) with the details pre-filled, so they work on any static host. To receive them by email instead, add a server-side handler and change the `form[data-wa]` handler in `site.js`.

## Deployment

Upload everything except `_build/` (it is also blocked by `.htaccess`). `.htaccess` enables compression, caching, security headers, the custom 404 page and 301 redirects for old URLs.
