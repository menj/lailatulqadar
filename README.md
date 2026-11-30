# Lailatulqadar: technical reference

The Twenty Twenty-Five child theme behind lailatulqadar.guide, a fixed guide to Laylat al-Qadr in English and Malay. This file is the entry point for developers, hosts and anyone who builds, tests or deploys the theme.

The site owner's guide is `readme.txt`. The fixed facts and rules are in `SSOT.md`, which wins on any matter of fact.

Releases are in `CHANGELOG.md`, and the update notes and the roadmap in `UPGRADING.md`. The detailed references sit in `docs/`, listed at the end.

## At a glance

| Item | Value |
|---|---|
| Version | 1.25.0 (`style.css`, `LQ_VERSION` in `functions.php`) |
| Parent | Twenty Twenty-Five, which must stay installed (tested with its 1.5) |
| WordPress | 6.7 or later, tested up to 7.1 |
| PHP | 8.4 or later. The bundled WP TOC needs it; on an older PHP it does not load and the site shows no table of contents |
| Plugins | None needed. Rank Math is supported and takes over titles, descriptions and the sitemap when active |
| Languages | English at the root, Malay under `/ms/`, built in (no translation plugin) |
| Web server | Apache gets its rules written by the theme. Nginx needs the rules below in the server block |
| Multisite | Error pages are written by the main site only and stay on a theme switch. The `.htaccess` sections are written by whichever site runs the theme (see the roadmap) |
| Licence | GNU GPL version 3 or later; the full text is in `LICENSE` at the theme root |
| Build step | None for the theme. Python scripts in `bin/` check content and fetch images |

## Install

1. Install Twenty Twenty-Five. It must stay installed; it need not be active.
2. Upload the zip at Appearance > Themes > Add New, or copy the `lailatulqadar` folder into `wp-content/themes/` over FTP with hidden files shown.
3. Activate it and open any admin screen as an administrator. Setup runs once and creates the pages in both languages.
4. Read the report on Appearance, Theme Options, Tools.

The folder is `lailatulqadar`, all lower case.

## Build, test and release

`git archive` leaves out `.github`, `bin`, `tests`, `.claude` and the git files, as `.gitattributes` marks them:

```bash
git archive --format=zip --prefix=lailatulqadar/ -o lailatulqadar-$(sed -n 's/^Version:[[:space:]]*//p' style.css).zip HEAD
```

The checks, run from the theme folder. Each test file runs on its own without WordPress, through `tests/stubs/wordpress.php` where it needs one:

```bash
find . -name '*.php' -not -path './.git/*' -print0 | xargs -0 -n1 php -l
node tests/a11y-axe.js            # axe-core, needs playwright and axe-core; see the header of the file
php tests/error-pages-test.php
php tests/hardening-test.php
php tests/htaccess-files-test.php
php tests/no-blog-test.php
php tests/path-chapters-test.php
php tests/schema-graph-test.php
php tests/search-permalinks-test.php
php tests/security-detector-test.php
php tests/toc-test.php
php tests/admin-actions-test.php
php tests/unlist-test.php
php tests/supersede-test.php
php tests/dev-files-test.php
php bin/build-error-pages.php --check
python3 bin/check-content.py
```

GitHub Actions runs `bin/check-content.py` on pull requests that touch `content/` or `inc/data/pages.json` (`.github/workflows/content.yml`). The images workflow (`.github/workflows/images.yml`) is started by hand and runs `bin/fetch-commons-images.py`, with `PIXABAY_API_KEY` and `PEXELS_API_KEY` from the repository secrets.

After an article changes, run `php bin/build-seed-history.php > inc/data/seed-history.json.new` and move the file into place, so setup still knows every shipped version. After the error page text changes, run `php bin/build-error-pages.php`.

To release: bump the version in `style.css`, `functions.php` (`LQ_VERSION`), `readme.txt` (Stable tag and changelog), `SSOT.md` and the At a glance table of this file, add the entry to `CHANGELOG.md`, add a note to `UPGRADING.md` if the owner must act, run the checks and build the zip.

## Architecture

### Boot sequence

1. `functions.php` defines `LQ_VERSION`, `LQ_DIR` and `LQ_URI`.
2. It lists every file in `inc/` it loads, checks each one is readable (`inc/settings.php` too, which loads in the admin only), and then loads them inside a `try`. A missing or half-written file sends visitors to `lq_incomplete_theme()` (the upload guard, below).
3. `after_setup_theme` loads the text domain and declares `title-tag`, `automatic-feed-links` and the editor styles. XML-RPC is shut at priority 1 there (`lq_sec_xmlrpc()`).
4. `init` at priority 0 answers scanner probes with a short 404 (`lq_short_circuit_probe()`), before the query runs.
5. The first admin visit by an administrator after activation or a version change runs setup (`inc/setup.php`): pages, translations, the front page, shipped articles and the SEO prefill. It never runs on a front-end request.
6. `admin_init` writes or repairs the error pages and the `.htaccess` sections. `switch_theme` removes them.

### File map

`SSOT.md` has the full map, file by file. In outline:

| Path | Contents |
|---|---|
| `style.css`, `functions.php`, `theme.json` | Header, boot, palette, fonts and layout |
| `templates/` | front-page, page, page-home, page-no-title, index, search, 404 |
| `parts/` | header and footer |
| `patterns/` | The English and Malay front pages, and the empty-results message |
| `wp-toc/` | WP TOC 1.1.0, bundled unchanged (table of contents) |
| `blocks/` | breadcrumbs, contents, guide-menu, image-credits, in-brief, language-switcher, logo-mark, night-window, odd-nights, page-details, path-nav, photo, preferred-source, scheme-toggle, social-icons, sources |
| `inc/` | One file per feature: languages, setup, SEO and schema, the Ramadan calendar, the night window, contextual links, images, the WP TOC glue (`toc.php`) and footnote ids (`footnotes.php`), security, hardening, error pages, the settings screen and the built-in plugin features |
| `inc/data/` | The page registry, the shared phrase map, the reading-path chapters, image credits, seed and title histories |
| `content/<lang>/<key>.json` | The shipped articles, read with `json_decode()` and never executed |
| `css/`, `js/`, `fonts/`, `images/` | Styles, scripts (the adhan prayer-time library in `js/vendor/`), self-hosted fonts, logo and photographs |
| `errors/` | Static 403, 500, 502, 503 and 504 pages for a site at the domain root |
| `languages/` | POT file and the `ms_MY` translation |
| `bin/`, `tests/` | Build and check scripts, and the tests. Not shipped |
| `docs/` | The detailed references |

### Front page reading path

`patterns/front-en.php` and `patterns/front-ms.php` hold a wide "Read the guide" group with `lailatulqadar/guide-menu` (`set` path, `chapters` on). `blocks/guide-menu/render.php` draws one `section.lq-chapter` per chapter of `inc/data/path-chapters.json` and a card (`li.lq-gcard`) per page, from `lq_page_summary()`, `lq_page_icon()` and `lq_reading_minutes_cached()` in `inc/helpers.php`; the styles are the `lq-chapter*` and `lq-gcard*` rules in `css/front.css`. Without chapters, or when the path and the chapters do not line up, the block prints the plain numbered list.

### Guide page parts

`templates/page.html` runs: breadcrumbs, title, `lailatulqadar/page-details`, `lailatulqadar/in-brief`, the text (with the contents list after its In brief box), `lailatulqadar/sources`, `lailatulqadar/path-nav`. Everything lives in `inc/page-parts.php`, with `css/page-parts.css`. A guide page is a page in the `path` set of `inc/data/pages.json` (`lailatulqadar_is_guide_page()`); the language homes, About, Contact and the Sitemap take none of the parts.

- Strings come from `lailatulqadar_t()`, English or Malay by the page's language. The author's name stays in the structured data only.
- Dates: `lailatulqadar_date_label()` adds the Hijri date from `IntlDateFormatter` with the `islamic-umalqura` calendar. Without intl it returns '' and the date is left out.
- Contents: `lailatulqadar_heading_anchor()` (on `render_block_core/heading`) gives H2s an id; WP TOC draws the list (see below).
- Sources: `lailatulqadar_page_sources()` returns the quotations (`lq_sc_quotations()`) and the footnotes that name a source (`lq_sc_citation()`); `lq_schema_graph()` builds the `citation` nodes from the same list.
- Tables: `lailatulqadar_table_parts()` (on `render_block_core/table`) adds `lq-table`, `role="region"`, `tabindex="0"` and the caption as the label.
- Post meta: `_lq_reviewed` (Y-m-d) and `_lq_brief` (points, one a line), from the Guide page box.

### Table of contents (WP TOC)

`wp-toc/` is WP TOC 1.1.0 from https://github.com/menj/wp-toc, bundled unchanged (`wp-toc.php`, `includes/`, `assets/`, `languages/` and the licences). `functions.php` loads `wp-toc/wp-toc.php` with the other files; it stops before its `includes/` on a PHP older than 8.4 and shows administrators a notice. To update it, copy the new release over the folder and keep `inc/toc.php` in step with its filters. Its own docs are in its repo; `wp-toc/README.md` is the copy shipped with it.

`inc/toc.php` fits it to the site through WP TOC's filters only:

- `wp_toc_auto_insert`: the automatic list on guide pages only, H2 headings, at least `lailatulqadar_contents_min` (3), before the first heading, so after the In brief box.
- `wp_toc_default_atts` and `wp_toc_html`: the title, and the name of an untitled list, read "On this page" or "Kandungan halaman" by the page's language.
- `wp_toc_load_css` off: the `.wp-toc*` rules in `css/page-parts.css` style it in both schemes. `lailatulqadar_toc_assets()` loads that stylesheet on any page that places a list.
- `wp_toc_schema`: where the theme's graph reaches the page (no SEO plugin, or Rank Math, `lailatulqadar_toc_theme_graph()`), WP TOC prints no JSON-LD of its own. `lailatulqadar_toc_graph()` (on `lq_schema_graph` at 20) adds its sections, as `WebPageElement` nodes, to the `hasPart` of the WebPage node with the same `@id`; when Rank Math's canonical differs from the permalink, the two `@id` values differ, and the sections go to the `#webpage` node whose `url` is the page they point into (`lailatulqadar_toc_graph_page()`). The page keeps one graph, and WP TOC's microdata on the list carries the section ids. With Yoast, SEOPress, All in One SEO or The SEO Framework the theme prints no graph, so WP TOC keeps its own JSON-LD, which takes that plugin's WebPage `@id`.
- An untitled list is named in the page's language, the visible summary of a collapsible one included (`lailatulqadar_toc_name()` on `wp_toc_html`).
- Below PHP 8.4 WP TOC does not load; `lailatulqadar_toc_fallback_shortcodes()` registers `[wp_toc]` and `[auto_toc]` to print nothing, so they never show as text.
- The Contents block (`blocks/contents/`, attributes `tags`, `title`, `showTitle`) prints WP TOC's `[wp_toc]` placeholder through `WP_TOC::shortcode()`. `[wp_toc]` and `[auto_toc]` are WP TOC's own.

### Print and PDF

`css/print.css` is enqueued on every front view with `media="print"` (`lq_enqueue_front()`), after `css/mobile.css`. It is based on Hartija CSS Print Framework 1.0 (MIT, `RESOURCES.md`). It sets the palette to black on white through the preset colour variables, so every block follows, whatever `data-scheme` holds; leaves out the screen-only parts by class (header menu, language and scheme switches, breadcrumbs, path navigation, footer, reading progress bar, `.wp-toc`, the night planner's `.lq-nw__app`, buttons, the preferred source button); writes link addresses after external links in the text, `.lq-sources` and `.wp-block-footnotes`, but not after `#` links, footnote numbers, image links or addresses in percent-encoded Arabic; and keeps verses, hadith cards, the In brief box, figures, table rows and footnotes whole.

The page details block (`blocks/page-details/render.php`) adds two items: the Print or save as PDF button (`.lq-details__item--print`, `hidden` until `js/print.js` runs, then `window.print()`), and the page's address (`.lq-details__item--source`), hidden on screen and shown on paper. `js/print.js` loads with `css/page-parts.css` on guide pages.

### Google preferred source

`inc/preferred-source.php` follows Google's "preferred sources" help page. `lailatulqadar_prefsrc_html( $place )` draws the button (`.lq-prefsrc`, styled in `css/front.css`) for `guide` (page details block), `footer` (the `lailatulqadar/preferred-source` block with `context` footer in `parts/footer.html`) and `inline` (the block elsewhere, `[lailatulqadar_preferred_source]`). The button is always a link to `https://www.google.com/preferences/source?q=<domain>`; `lailatulqadar_prefsrc_domain()` takes the host of `home_url()`, or '' for a site in a subdirectory, which Google does not list, and then nothing prints. In `button` mode `lailatulqadar_prefsrc_enqueue()`, called each time a button prints, loads `https://news.google.com/swg/js/v1/publisher.js` (async, `preferred-sources-control="manual"` added by `lailatulqadar_prefsrc_script_tag()`) and `js/preferred-source.js`, so only views that print a button load them (a block theme renders the template before `wp_head`); the script queues on `PREFERRED_SOURCE`, calls `init()` with the theme (`dark` for night, `light` for dawn, the system's for auto) and `ms` or `en`, and turns a click into `addPreferredSource()`. If the library fails, the link still goes to Google's tool.

### Glossary

`content/<lang>/glossary.json` is the Glossary page (key `glossary`, sets `footer`), seeded and refreshed by setup like any article. Its terms sit in `<dl class="lq-glossary">` blocks, one per group, each entry a `<div class="lq-glossary__entry" id="<term>">` holding the `<dt>` (`<dfn>` and the Arabic in `.lq-glossary__ar`) and the `<dd>` (the definition, then a `.lq-glossary__more` link to the page that treats the term, written as `{{url:<key>}}`). `lq_sc_glossary()` reads that markup and `lq_schema_graph()` turns it into a `DefinedTermSet` with a `DefinedTerm` per entry. The styles are the `.lq-glossary` rules in `css/front.css`. A new term goes in both languages, with an `id` that stays fixed, since other pages may link to it.

`inc/footnotes.php`: `lailatulqadar_footnote_ref_ids()` (on `the_content` at 12) gives the second and later citations of one footnote the ids `<note>-link-2`, `-link-3`, since core repeats `<note>-link` at each.

## Settings

Appearance, Theme Options (`inc/settings.php`), capability `manage_options`. Everything is stored in one option, `lailatulqadar_settings` (`LQ_OPTION`), and each tab saves only its own fields. `SSOT.md` lists every key.

Tabs, in order: General, Languages, Colours, Ramadan Dates, Login, Search, Contextual links, Images, Reading and sharing, Security, Tools. General, Search, Security and Tools open with a full reload, since they run reports; the rest switch without one. `docs/settings.md` describes every field.

The Security tab is drawn by `inc/security.php`, with `js/security.js` and `css/security.css` loaded only while it is open. The Tools tab also holds the error pages (`inc/error-pages.php`).

## Hooks, filters and constants

| Filter | Effect |
|---|---|
| `lq_schema_graph` | The JSON-LD graph before it prints |
| `lq_contextual_links_map` | The phrase map |
| `lq_contextual_links_enabled` | Contextual links on a given page |
| `lq_night_window_config` | The night window's cities and strings |
| `lq_ramadan_today` | The date the Ramadan calendar counts from |
| `lq_path_show_upcoming` | Whether the reading path lists unpublished pages as "Coming soon" (default true) |
| `lq_slug_stopwords` | The words left out of new slugs (a, an, the) |
| `lq_sec_rest_allow` | REST route prefixes exempt from the logged-in write lock |
| `lq_allow_parent_variations` | Show the parent's style variations |
| `lailatulqadar_unlist_enabled` | The built-in unlisting |
| `lailatulqadar_search_reserved_bases` | Words the search base may not take |
| `lailatulqadar_is_guide_page` | Whether a page takes the guide page parts (default: the pages of the reading path) |
| `lailatulqadar_contents_min` | Fewest H2 headings for the automatic table of contents (default 3) |
| `lailatulqadar_preferred_source_domain` | The domain the preferred source button sends to Google's tool; '' prints no button |

The theme also filters `wp_speculation_rules_configuration` (`lq_speculation_rules()` in `inc/assets.php`): prerender with moderate eagerness, in place of WordPress's prefetch.

Shortcodes: `[lq_ramadan]` (the year or dates of the next Ramadan), `[lq_lanah]`, `[lailatulqadar_social_icons]`, `[lailatulqadar_preferred_source]`, and WP TOC's `[wp_toc]` and `[auto_toc]` (attributes `tags`, `title`, `depth`, `min`, `collapsible`, `collapsed`).

| Constant | Set in | Effect |
|---|---|---|
| `LQ_VERSION`, `LQ_DIR`, `LQ_URI` | `functions.php` | Version and theme paths |
| `LQ_SECURITY_LOCK` | `wp-config.php` | False turns off the three remote-publishing locks (XML-RPC, application passwords, REST writes) without changing the settings |
| `LQ_BLOCK_DIRECT_FILES` | `wp-config.php` | False leaves out the "block direct file access" section |
| `LQ_KEEP_DOTFILES` | `wp-config.php` | True keeps the development files in the theme folder on any site; local and development sites keep them anyway |
| `LQ_SPAM_THRESHOLD` | `wp-config.php` | The score at which the spam gate holds a post |
| `LQ_TITLE_LIMIT`, `LQ_TITLE_SITE`, `LQ_TITLE_SEP` | `inc/seo.php` | 59, "Lailatulqadar" and " \| ": the whole title tag stays under 60 characters |
| `LQ_SEC_FILES_MARKER` | `inc/security.php` | The marker of the direct-access section |
| `LAILATULQADAR_META_REVIEWED`, `LAILATULQADAR_META_BRIEF` | `inc/page-parts.php` | `_lq_reviewed` and `_lq_brief`, the Guide page box's meta keys |
| `WP_TOC_VERSION`, `WP_TOC_FILE`, `WP_TOC_DIR` | `wp-toc/wp-toc.php` | Defined by WP TOC when it loads; `WP_TOC_URL` may be set in `wp-config.php` to give its folder URL |

The theme defines no `*_ALLOW_*` constant, since it has no switch for core files (see the roadmap in `UPGRADING.md`).

## Security

### The upload guard

The owner uploads over FTP, one file at a time. While a file is missing or half written, visitors get a 503 "Back shortly" page in English and Malay, with `Retry-After: 300`, `no-store` and `noindex` (`lq_incomplete_theme()`). The error log gets one line per problem every ten minutes.

The login screen (known by its path), AJAX, cron and WP-CLI go on. The admin sees the page only when a file broke part-way through loading.

`functions.php` holds the guard and is parsed before any of it runs, so it cannot guard itself: a `functions.php` cut off part-way still gives a PHP error. Uploading to a temporary folder and renaming it into place avoids that.

### Development files clean-up

An FTP upload of the working copy brings the repository and the development folders to the server. `inc/dev-files.php` deletes them: every entry at the top of the theme folder whose name begins with a dot, but `.htaccess`, `.user.ini` and `.well-known`, and the `bin/`, `tests/` and `tools/` folders (`lailatulqadar_devfiles_entries()`). `docs/`, `inc/data/`, the code and the rest stay. Read-only entries are made writable first; a symlink is unlinked and never followed (`lailatulqadar_devfiles_remove()`).

- When: on `init` (priority 1) of the first request of any kind whose theme version differs from `lailatulqadar_devfiles_version` (autoloaded, so the check costs no query; `lailatulqadar_devfiles_maybe_run()`), and every hour through the WP-Cron event `lailatulqadar_devfiles_hourly`, which does nothing while the folder has no development entries and otherwise deletes the recorded version and runs the same clean-up (`lailatulqadar_devfiles_hourly()`). The event is scheduled on `init` and cleared on `switch_theme`. It needs WP-Cron, or a server cron that calls `wp-cron.php` at least hourly where `DISABLE_WP_CRON` is set.
- One request at a time, through the lease `lailatulqadar_devfiles_lease` (`"<unix time> <token>"`, not autoloaded). A request reads it first, so one held fresh costs one query. A free lease is taken with one `INSERT IGNORE`; core's `add_option()` is not used, because it is an `INSERT ... ON DUPLICATE KEY UPDATE` that two requests missing the row would both win. A lease unrenewed for five minutes is taken over with one `UPDATE ... WHERE option_value = <the stale value>`, which only one request changes; the running clean-up renews it the same way at most once a minute and stops if it lost it. `lailatulqadar_devfiles_release()` deletes it only while it holds this request's value. After taking it, the version is read from the table, past the cache, and the run stops if another request recorded it.
- The version is recorded only when nothing is left. Otherwise the lease stays, so the next try waits five minutes, and the error log gets one line a day (`lailatulqadar_devfiles_logged` holds the day): how many entries could not be removed, to be deleted by FTP.
- Kept on a local or development site (`wp_get_environment_type()`) and where `LQ_KEEP_DOTFILES` is true; there the event is not scheduled, and an existing one is cleared.
- Until the first clean-up has run, the theme folder's `.htaccess` (below) refuses the dot entries and `tests/`, `bin/` and `docs/` on Apache.

`tests/dev-files-test.php` builds a temporary theme folder and a fake `$wpdb` with MySQL's rows-affected rules and checks every case above.

### Accounts, probes and XML-RPC

- Visitors who are not logged in get no `/wp/v2/users` routes, and `?author=N` answers them with a 404. Any logged-in user, a subscriber included, keeps both (`is_user_logged_in()`).
- Scanner probes (PHP files that are not WordPress's entry points, and dot files such as `.env`) get a short 404 on `init`. A real file behind the path is never cut short. `tests/hardening-test.php` covers it.
- The Security tab turns off XML-RPC, application passwords and REST writes from outside a logged-in browser, all on by default. It also holds gambling spam and anything published from outside the editor as Pending, and answers 410 Gone on the address of spam it trashed.
- Failed logins are counted by account name for a rolling day, and each administrator login is recorded with its time and IP address.

### The theme folder's own rules

`.htaccess` in the theme folder is read before WordPress runs. It refuses:

- every dot entry (`.git`, `.claude`, `.env` and the like), with `.well-known` left open;
- every PHP file in the theme;
- the `tests`, `bin` and `docs` folders;
- every Markdown file by name.

`docs/settings.md` and `readme.txt` stay open, since the Theme Options footer links to them. `tests/`, `bin/` and `docs/` carry a deny-all `.htaccess` of their own (`docs/settings.md` excepted), and their PHP scripts exit unless run from the command line.

### The sections in the site's .htaccess

On Apache with a writable `.htaccess`, `lq_sec_sync_htaccess()` keeps two marked sections. It runs on an admin visit at most once an hour, at once when the settings are saved, and on activation. `lq_sec_remove_htaccess()` takes both out on a theme switch. For a site at the domain root they read:

```apache
# BEGIN Block xmlrpc.php
<Files xmlrpc.php>
<IfModule mod_authz_core.c>
Require all denied
</IfModule>
<IfModule !mod_authz_core.c>
Order Deny,Allow
Deny from all
</IfModule>
</Files>
# END Block xmlrpc.php
# BEGIN Lailatul Qadar: block direct file access
<IfModule mod_rewrite.c>
RewriteEngine On
RewriteRule (^|/)\.(git|claude) - [F]
RewriteRule ^wp-includes/(?!(js/tinymce/wp-tinymce|ms-files)\.php$).+\.php(/|$) - [F]
RewriteRule ^wp-admin/includes/.+\.php(/|$) - [F]
RewriteRule ^(wp-config\.php|wp-settings\.php|wp-config-sample\.php|wp-admin/install\.php|readme\.html)(/|$) - [F]
RewriteRule ^wp-content/themes/.+\.php(/|$) - [F]
RewriteRule ^wp-content/.+\.log(/|$) - [F]
RewriteRule ^wp-content/themes/lailatulqadar/(tests|bin)(/|$) - [F]
RewriteRule ^wp-content/themes/lailatulqadar/docs(/(?!settings\.md$)|$) - [F]
</IfModule>
# END Lailatul Qadar: block direct file access
```

"Block xmlrpc.php" is there only while XML-RPC is off. The marker name is a common one, so a switch between themes that use it never writes the section twice.

The rules carry the site's own folder prefixes. With WordPress in its own folder below the `.htaccess`, a rule for `wp-config.php` one folder up is added. Define `LQ_BLOCK_DIRECT_FILES` as false to leave the second section out. `tests/htaccess-files-test.php` checks the lines and the theme's own files.

### Security audit and server headers

The theme was audited on 22 November 2026 (1.22.1); `SSOT.md` holds the record. The rules it keeps, each checked by a test:

- Every `admin_post_*` and `wp_ajax_*` handler checks a capability first, then a nonce, before it reads the request, and every refusal answers with its HTTP status (403, or 400 and 409 for a bad page or a running setup). No handler is open to visitors and the theme registers no REST route (`tests/admin-actions-test.php`).
- The site's `.htaccess` section refuses `.log` files under `wp-content`, `debug.log` above all (`tests/htaccess-files-test.php`).
- No WordPress version in the page head or the feeds (`the_generator`, `inc/hardening.php`; `tests/hardening-test.php`).

The theme sends no site-wide security headers: they belong to the server, the CDN or a security plugin, where they cover every response. A starting point for Apache:

```apache
<IfModule mod_headers.c>
Header always set X-Content-Type-Options "nosniff"
Header always set Referrer-Policy "strict-origin-when-cross-origin"
Header always set X-Frame-Options "SAMEORIGIN"
Header always set Permissions-Policy "camera=(), microphone=(), payment=()"
</IfModule>
Options -Indexes
```

For Nginx, `add_header` with the same values and `autoindex off;`. Set HSTS once the whole site runs on HTTPS, and `expose_php = Off` in `php.ini` so PHP stops naming its version. The night planner asks for the visitor's location, so leave `geolocation` out of `Permissions-Policy`.

### Nginx

Nginx reads no `.htaccess`. Put these in the server block above every other regex `location`, the `location ~ \.php$` block that hands PHP to PHP-FPM and any static-file block among them: Nginx takes the first regex location that matches, so a rule further down never runs.

Where the host keeps such blocks in an include, merge the denials into them instead. Check for a matching `location ^~` or exact `location =` block too (for `/wp-content/` or the themes folder, say): Nginx skips every regex location after one of those matches, so put the denials inside it.

```nginx
location ~ /\.(git|claude) { return 403; }
location ~ ^/wp-content/themes/lailatulqadar[^/]*/(.+/)?\.(?!well-known(/|$)) { return 403; }
location ~ ^/wp-includes/(?!js/tinymce/wp-tinymce\.php$|ms-files\.php$).+\.php(/|$) { return 403; }
location ~ ^/wp-admin/includes/.+\.php(/|$) { return 403; }
location ~ ^/(wp-config\.php|wp-settings\.php|wp-config-sample\.php|wp-admin/install\.php|readme\.html)(/|$) { return 403; }
location ~ ^/wp-content/themes/.+\.php(/|$) { return 403; }
location ~* ^/wp-content/.+\.log(/|$) { return 403; }
location ~ ^/wp-content/themes/lailatulqadar[^/]*/(tests|bin)(/|$) { return 403; }
location ~ ^/wp-content/themes/lailatulqadar[^/]*/docs(/(?!settings\.md$)|$) { return 403; }
location ~* ^/wp-content/themes/lailatulqadar[^/]*/(?!docs/settings\.md$).+\.md$ { return 403; }
location = /xmlrpc.php { return 403; }
```

The first line refuses `.git` and `.claude` anywhere on the site, as the section in the site's `.htaccess` does. The second refuses every other dot file and folder inside the theme folder only, with `.well-known` left open, as the theme folder's `.htaccess` does. Neither touches a dot path another application on the host may serve.

The `(/|$)` endings also catch a PHP file asked for with path info after it, as the Apache rules do.

The `lailatulqadar[^/]*` in the theme rules also covers the `lailatulqadar-new` and `lailatulqadar-old` folders of an FTP update, which Nginx would otherwise serve while both sit on the server.

Leave out the last line while XML-RPC is switched on. For WordPress in a subfolder, put its path in front of every rule but the first (the `.git` and `.claude` rule stays global), as in `^/blog/wp-includes/`, and the theme-folder rules with it (`^/blog/wp-content/themes/lailatulqadar/`). WordPress also reads `wp-config.php` from the folder above its own, so refuse both copies: `location ~ ^/blog/wp-config\.php(/|$) { return 403; }` and `location ~ ^/wp-config\.php(/|$) { return 403; }`.

### The installer

The theme cannot protect a site whose WordPress core sits on the server without `wp-config.php`, since the installer then answers anyone. Upload `wp-config.php` first, or upload core to a folder the web server does not serve and rename it into place.

## Error pages

WordPress reads three files from `wp-content` when it cannot build a page:

| File | Shown when | Status sent |
|---|---|---|
| `maintenance.php` | WordPress is updating | 503, `Retry-After: 600` |
| `php-error.php` | a fatal PHP error | 500 |
| `db-error.php` | the database cannot be reached | 503, `Retry-After: 600` |

The theme writes them on activation, on an administrator's admin page when one is missing or outdated, and at once with Install error pages on the Tools tab.

A file marked `Lailatulqadar error page drop-in`, or one another theme marked "safe to delete", is replaced. Any other file is left alone. On a theme switch the theme deletes its own files.

The theme also writes static 403, 500, 502, 503 and 504 pages into `wp-content/lailatulqadar-errors/`, with the site's name and real home address. Copy the `ErrorDocument` lines from the Tools tab. At the domain root they read:

```apache
ErrorDocument 403 /wp-content/lailatulqadar-errors/403.html
ErrorDocument 500 /wp-content/lailatulqadar-errors/500.html
ErrorDocument 502 /wp-content/lailatulqadar-errors/502.html
ErrorDocument 503 /wp-content/lailatulqadar-errors/503.html
ErrorDocument 504 /wp-content/lailatulqadar-errors/504.html
```

On Nginx: `error_page 403 /wp-content/lailatulqadar-errors/403.html;` and so on for each code. Where `wp-content` sits below a subfolder, use its real address, as in `/blog/wp-content/lailatulqadar-errors/403.html`; the tab's lines show it.

Every page carries the mark as its tab icon, as a `data:` address built from the inline mark, so it needs no path.

`errors/` keeps the copies for a site at the domain root, rebuilt with `php bin/build-error-pages.php`. On a network only the main site writes the files, and they stay on a theme switch, since every site shares `wp-content`. `docs/settings.md` has the details.

## Browser icons

`lq_default_icons()` (`inc/assets.php`) prints `images/favicon.svg`, `favicon-32.png`, `apple-touch-icon.png`, `site.webmanifest` and `theme-color` #141b2e on `wp_head`, `admin_head` and, through `lq_login_icons()`, `login_head`, while `has_site_icon()` is false. With a Site Icon, WordPress prints its own tags.

`/favicon.ico` reaches WordPress when no such file sits in the site root. On a site in a subfolder, such as `example.com/blog/`, browsers still ask for `example.com/favicon.ico`, which WordPress never sees: put a copy of `images/favicon.ico` at the domain root there. The head tags cover the pages either way. `lq_serve_favicon()` answers it on `template_redirect` (priority 0, so HEAD is covered) and `do_faviconico` with `images/favicon.ico`, `Cache-Control: public, max-age=86400` and an ETag, with a 304 on a match. With a Site Icon, WordPress redirects to it. The manifest is a static file with relative icon paths. The theme `.htaccess` refuses dot files, PHP, Markdown, `tests`, `bin` and `docs` only, so the icons are served (`tests/htaccess-files-test.php`).

## SEO and structured data

- Title tags read `<page> | Lailatulqadar` and stay under 60 characters (`lq_compose_title()`), with Rank Math too.
- Meta descriptions are stored on each page.
- Every page carries one JSON-LD graph, merged into Rank Math's graph when it is active.
- A guide page's Article cites what its Evidence and sources block lists, and a review date becomes the WebPage's `lastReviewed`.
- There is an XML sitemap trimmed to pages, an image sitemap at `/image-sitemap.xml` and hreflang links between the languages.

`docs/seo.md`, `docs/google-guidelines.md` and `docs/rank-math.md` have the details.

## Performance

- Fonts are self-hosted WOFF2 subsets. Arslan Wessam downloads only on pages with Arabic (`unicode-range`), and the Qur'an face only where a verse is shown.
- Images are WebP at 640 and 1200 pixels, each under 200 KB, with `srcset`. The lead image loads eagerly with `fetchpriority="high"`, and later ones lazily.
- Scanner probes stop on `init`, where each used to render the 41 KB 404 page.
- The settings screen's CSS and JS load on that screen only.
- The night window works out prayer times in the browser, so it costs the server nothing.

## Detailed references

| File | Covers |
|---|---|
| `docs/settings.md` | Every Theme Options field, and the error pages |
| `docs/blocks.md` | The blocks, their attributes and the front page's arc |
| `docs/content.md` | The shipped articles and how setup writes them |
| `docs/languages.md` | English and Malay without a plugin |
| `docs/night-window.md` | The Night Planner's night window |
| `docs/seo.md` | Keyword targets per page |
| `docs/google-guidelines.md` | Google's guidelines and the structured data types in use |
| `docs/rank-math.md` | What the theme hands to Rank Math |
| `docs/parent-theme.md` | Compatibility with Twenty Twenty-Five |
