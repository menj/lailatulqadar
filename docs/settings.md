# Settings reference

Appearance > Theme Options. Each tab saves only its own fields. The screen is a card layout: the tabs switch without a reload, except General, Search, Security and Tools, whose panels run report queries and open with a full reload (arrow keys, Home and End move between tabs; without JavaScript each tab is a link). Two-valued settings are toggle switches, the link caps are sliders that show their value, and the accents use the WordPress colour picker. The page needs the manage_options capability; its CSS and JS (`css/admin.css`, `js/admin.js`, `css/security.css`, `js/security.js`) load on this screen only, by its hook suffix.

## General
- **Logo calligraphy.** A transparent PNG from the Media Library, recoloured to the scheme's gold; empty means typeset calligraphy.
- **Author for structured data.** Name and profile address of the author of every guide article. Not used while an SEO plugin outputs the structured data.
- **Footer note (English, Bahasa Melayu).** One line above the copyright notice in the footer. Empty hides it.
- **Guide pages.** Read-only table showing whether each page exists and is published in each language, with edit links.

## Languages
- **How the two languages work.** Explains the arrangement and shows the Malay home address (/ms/).
- **Site name on Malay pages.** Default "Lailatulqadar".
- **Switcher label.** Text shown in the language switcher.

## Colours
- **Colour scheme.** Night, dawn, or follow the visitor's device, chosen on three cards. This is what first-time visitors see.
- **Visitor switch.** A toggle that shows or hides the light and dark switch in the header. A visitor's choice is stored in their own browser.
- **Night accent, Dawn accent.** Colour for the Arabic verse, links and buttons. Keep a contrast ratio of at least 4.5:1 against the background.

## Ramadan Dates
- **Automatic dates.** The next five Ramadans from the Umm al-Qura table, with the alternative start and the evening the 27th night begins.
- **Override one year.** Hijri year, 1 Ramadan and an alternative 1 Ramadan. Empty fields mean automatic dates.

## Login
- **Login screen.** Tagline and note on the login screen, in English and Malay. An empty tagline uses the default; an empty note shows nothing.

## Search
- **Webmaster tools verification.** Google Search Console and Bing Webmaster Tools codes, printed as meta tags on the front page. Hidden while an SEO plugin handles them.
- **Search appearance.** Every guide page in both languages with its title tag and meta description and a length badge (green within 60 and 130 characters, red over). Edit values in the Search appearance box on each page. When an SEO plugin is active the theme stops printing these tags and says so here.

## Contextual links
- **How contextual links work.** Explains the rules and shows how many pages the shared map lists here and on the other sites.
- **This site and other sites.** Turn each kind of link on or off, and set the most links of each kind on one page (defaults 4 and 3). Links to other sites appear on English pages only.
- **Extra phrases.** One per line, "phrase | address". An address beginning with / is on this site; a full address must be on this site or on a site the shared map names. Lines here are read before the shared map, so they win. Malay pages have their own field, for addresses on this site only.
- **Pages without links.** Page slugs that never receive contextual links.

## Images
- **Featured images.** When setup runs, set each page's lead image as its featured image. An image an editor chose is never replaced, and one an editor removed is not put back.

## Reading and sharing
- **Reading progress bar.** On or off; colour (empty follows the scheme accent); height from 2 to 8px; top or bottom of the window; the post types it shows on (pages by default). Never on the language homes, and off while the Reading Progress Bar plugin is active.
- **Social icons.** A footer switch and an address for X, Facebook, YouTube, Instagram, TikTok, Threads, Bluesky, Mastodon, Telegram, WhatsApp, Signal, LINE, Discord, Reddit, Pinterest, Spotify, SoundCloud, Vimeo, Substack, Medium, GitHub, Goodreads and Wikipedia. A network without an address gets no icon. The Social icons block and pattern and `[lailatulqadar_social_icons]` print the same row elsewhere.
- **Google preferred source** (1.23.0). Mode: "Link to Google's tool" (default; a link to Google's source preferences tool for the site's domain, nothing loads from Google), "Google's flow in the page" (loads Google's preferred sources library on the pages that show the button and opens Google's flow in place), or Off. Two switches: on guide pages beside the page details, and in the footer. The section links to the site in Google's tool, or says the site lives in a subdirectory, which Google cannot list; then no button prints. The Preferred source block and `[lailatulqadar_preferred_source]` place it elsewhere.
- **Search addresses.** A switch for /search/term/ addresses and the base. The base can also be set in Settings > Permalinks.
- **Unlisted pages.** No setting here: the Unlisted box sits in the page editor, and Quick Edit and Bulk Edit carry it too.

## Security
- **Remote publishing.** Turn off XML-RPC (xmlrpc.php answers 403; on Apache a "Block xmlrpc.php" section is kept in .htaccess), turn off application passwords, and allow REST API changes only from a logged-in browser session with a valid nonce. Anonymous requests and all reads are unchanged. Passwords sent through XML-RPC are refused even when XML-RPC is switched back on. `define( 'LQ_SECURITY_LOCK', false );` in wp-config.php turns these three off.
- **Direct file access (Apache).** Beside "Block xmlrpc.php" the theme keeps a "Lailatul Qadar: block direct file access" section in `.htaccess`, written on an admin visit at most once an hour and removed when another theme is activated. It answers 403 for PHP in `wp-includes` (the TinyMCE loader and `ms-files.php` stay open), `wp-admin/includes` and the themes folder, for `wp-config.php` (also one folder up), `wp-settings.php`, `wp-config-sample.php`, `wp-admin/install.php` and `readme.html`, for any path segment starting `.git` or `.claude`, and for the theme's `tests`, `bin` and `docs` (this file stays open). The rules carry the site's folder, so a site in a subfolder is covered. `define( 'LQ_BLOCK_DIRECT_FILES', false );` in wp-config.php leaves the section out. The theme folder's own `.htaccess` refuses the same theme folders, dot files, theme PHP and Markdown notes before WordPress runs.
- **New content.** Hold suspected gambling spam, and anything published from outside the editor, as Pending; answer 410 Gone on the address of spam trashed from this tab. The guide pages the theme seeds (`_lq_lang`, `_lq_key` or `_lq_seed_hash`, or a page created by the theme's own setup run) are exempt. A title or slug alone never exempts a post. Content added through WP-CLI counts as published from outside the editor. Private posts are logged but not held.
- **Clean up spam.** Scans posts and pages 100 at a time and moves the selected ones to the trash, never deleting them. Empty spam categories are deleted only when the button is pressed.
- **Passwords and sessions.** Revoke all application passwords; log out all sessions. Lists administrators with last login and application passwords.
- **Attacks seen, Activity, Security log.** XML-RPC requests counted per day, failed logins counted by account name, posts per day, burst publishing, guide pages with gambling links, and the log.

## Tools
- **Run setup.** Creates missing guide pages, links translations, sets the front page, adds the Malay site title if none exists, renames guide pages that are still empty drafts, and fills empty title tags and meta descriptions.
- **Reset settings.** Returns every setting to its default. Pages are untouched.

## Error pages (Tools tab)

WordPress reads three files from `wp-content` when it cannot build a page. The theme writes them when it is activated (`after_switch_theme`), again on an administrator's next admin page when a file is missing or outdated (`admin_init`, `edit_theme_options`), and at once with Install error pages on the Tools tab. When another theme is activated (`switch_theme`), it deletes the files that carry its marker.

| File | Shown when | Status sent |
|---|---|---|
| `maintenance.php` | WordPress is updating | 503, `Retry-After: 600` |
| `php-error.php` | a fatal PHP error | 500 |
| `db-error.php` | the database cannot be reached | 503, `Retry-After: 600` |

The table beside the button reads not installed, installed, outdated (an older copy of the theme) left behind by another theme, or another file left alone. A copy another theme left behind (marked "Written by the ... theme; safe to delete") is replaced. A file without such a mark, or without the marker `Lailatulqadar error page drop-in`, is never overwritten.

For the errors the web server answers before WordPress starts, the theme writes static 403, 500, 502, 503 and 504 pages into `wp-content/lailatulqadar-errors/`, at the same times as the drop-ins and with the same marker. Each copy carries the site's name and its real home address, so the home link works on a site in a subfolder. The theme removes them when another theme is activated; take the `ErrorDocument` lines out of `.htaccess` then. On a network every site shares `wp-content` and one `.htaccess`, so only the main site writes the pages and they carry its name and home address, as the drop-ins do. Copy the `.htaccess` lines from the Tools tab, which are built from the real address of `wp-content`. At the domain root they read:

```
ErrorDocument 403 /wp-content/lailatulqadar-errors/403.html
ErrorDocument 500 /wp-content/lailatulqadar-errors/500.html
ErrorDocument 502 /wp-content/lailatulqadar-errors/502.html
ErrorDocument 503 /wp-content/lailatulqadar-errors/503.html
ErrorDocument 504 /wp-content/lailatulqadar-errors/504.html
```

`errors/` in the theme keeps the copies for a site at the domain root, rebuilt with `php bin/build-error-pages.php`.

Rebuild them after changing `inc/error-page-html.php` with `php bin/build-error-pages.php`.
