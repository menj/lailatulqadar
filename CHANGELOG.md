# Changelog

All notable changes to the Lailatulqadar theme are recorded here.

## 1.25.2 (2026-12-24)

### Changed
- The Islamic Dilemma and the Qurʾān as Guardian (`dilemma`) links to the full answer on islamicdilemma.info (`/muslim-response/`), in both languages. The section "Why the Islamic dilemma is a false dilemma" gains one sentence naming it, and the further reading box lists it first. The Malay text says the page is in English, as the box label already does.
- `inc/data/seed-history.json` rebuilt with `bin/build-seed-history.php`. It adds the shipped versions of the articles that were missing from it, so an unedited page is still recognised. No hash was dropped.

## 1.25.1 (2026-12-08)

### Added
- Social icons for Goodreads and Wikipedia, from the CC0 part of the Minimalist Social Icons Pack (23 networks in all), with their address fields under Theme Options > Reading and sharing (`social_goodreads`, `social_wikipedia`).

### Fixed
- A network whose icon file is missing, as during an upload in progress, is left out of the row instead of printing an empty link.

## 1.25.0 (2026-11-30)

A glossary of the guide's Arabic terms, in English and Malay.

### Added
- **Glossary** at `/glossary/` and `/ms/glosari/` (page key `glossary`, footer and Sitemap, outside the reading path). Twenty-nine terms in four groups: the night and its chapter, worship in the night, sources and gradings, and time and the calendar. Each entry gives the term, its Arabic, a short definition that agrees with the page that treats it, and a link to that page, whose text names the term for screen readers.
- Definitions from the classical scholars, each with a note naming the book, volume and page and quoting the Arabic as the printed edition gives it, read on shamela.ws on 30 November 2026: Ibn Ḥajar's *Fatḥ al-Bārī* on iʿtikāf and on the name tarāwīḥ; al-Nawawī's commentary on Muslim for the ṣaḥīḥ grading, for al-Khaṭṭābī's account of the ḥasan and the weak, for marfūʿ and mawqūf, and for his statement that Laylat al-Qadr exists and is seen every year in Ramadan; Ṣaḥīḥ al-Bukhārī no. 993 on witr; and Ṣaḥīḥ al-Bukhārī no. 1901, quoted from its opening words on standing in prayer on Laylat al-Qadr. The other notes are the guide's own, already verified, carried over from the pages.
- `DefinedTermSet` with a `DefinedTerm` for each entry (name, Arabic as `alternateName`, description, its anchor, the page it links to as `subjectOf`) in the page's graph: `lq_sc_glossary()` in `inc/schema-content.php`, the node in `inc/schema.php`.
- `.lq-glossary` styles in `css/front.css`: one card a term on the palette, the Arabic in the Naskh face, the entry a link lands on outlined in the accent, and each card kept whole in print.

## 1.24.0 (2026-11-24)

Development files clean-up: an FTP upload of the working copy no longer leaves the repository and the development folders on the live server.

### Added
- `inc/dev-files.php`. On the first request of any kind after the theme version changes, the theme deletes every entry at the top of its folder whose name begins with a dot (`.git`, `.gitignore`, `.gitattributes`, `.github`, `.claude`, `.env` and the like) except `.htaccess`, `.user.ini` and `.well-known`, and the `bin/`, `tests/` and `tools/` folders. Read-only files, as git keeps its objects, are made writable first; a symlink is removed itself and never followed. `docs/`, `inc/data/`, the code and the rest of the theme stay.
- One request at a time, through a lease in the option `lailatulqadar_devfiles_lease`: a free lease is taken with one `INSERT IGNORE`, a lease unrenewed for five minutes is taken over with one compare-and-set `UPDATE`, the running clean-up renews it at most once a minute, and it is released with one `DELETE` only while it holds this request's value. After taking it, the recorded version is read again from the table, past the cache, and the run stops if another request finished.
- The version is recorded (`lailatulqadar_devfiles_version`, autoloaded, so the check per request costs no query) only once nothing is left. When something cannot be removed, the lease stays, so the next try comes after five minutes, never on every request, and the error log gets one line a day with the count and a request to delete the files by FTP.
- The WP-Cron event `lailatulqadar_devfiles_hourly` runs the same clean-up every hour, since an upload can bring `.git` back at any time; it does nothing while the folder has no development entries. Scheduled on `init`, cleared on `switch_theme`.
- Nothing is removed, and the event is not scheduled, on a local or development site (`wp_get_environment_type()`) or where `wp-config.php` defines `LQ_KEEP_DOTFILES` as true.
- `tests/dev-files-test.php`: listing, the kept environments and the constant, the lease (fresh, stale, two requests racing, renewal, loss), what is removed and what stays, symlinks, the recorded version, the stale-cache case, the hourly event and an unremovable file.

## 1.23.0 (2026-11-23)

Print and PDF, Google preferred sources, and eleven more social networks.

### Added
- **Print or save as PDF.** Guide pages carry a button on the details line, "Print or save as PDF" or "Cetak atau simpan sebagai PDF", that opens the browser's print dialog, where "Save as PDF" makes the file (`js/print.js`; hidden until the script runs, so no dead button shows without scripts).
- **Print layout** (`css/print.css`, loaded with `media="print"` on every view), based on Hartija CSS Print Framework 1.0 (MIT). Black on white whichever scheme is on screen; menus, the language and scheme switches, breadcrumbs, the previous and next row, the footer, the reading progress bar, the table of contents, the night planner's controls and every button left out; the site name as a small running head; the page's address under the title ("Online at", "Dalam talian di"); link addresses written after links in the text, the sources and the notes, except links within the page, footnote numbers and addresses in percent-encoded Arabic; headings kept with what follows; verses, hadith cards, table rows, pictures and notes kept whole; table headers repeated on each page; the Arabic faces kept.
- **Google preferred source** (`inc/preferred-source.php`, `blocks/preferred-source/`, `js/preferred-source.js`). A button in the theme's colours with the eight-pointed star, "Add as a preferred source on Google" or "Tambah sebagai sumber pilihan di Google", beside the page details on guide pages and in the footer, and wherever the Preferred source block or `[lailatulqadar_preferred_source]` is placed. Theme Options > Reading and sharing sets the mode: a link to Google's source preferences tool for the site's domain (default, nothing loads from Google), Google's flow in the page (Google's library with manual control; the same button opens the flow in the page's scheme and language, and stays a link until the library is ready), or off. A site in a subdirectory, which Google cannot list, prints no button. Settings `prefsrc_mode`, `prefsrc_guide`, `prefsrc_footer`; filter `lailatulqadar_preferred_source_domain`.
- Social icons for Signal, LINE, Discord, Reddit, Pinterest, Spotify, SoundCloud, Vimeo, Substack, Medium and GitHub, from the CC0 part of the Minimalist Social Icons Pack (21 networks in all). The pack's LinkedIn and Scribd icons are CC BY 4.0 and stay out. The ten icons already bundled match the new pack's paths.

### Changed
- The theme's author is MENJ, in the `style.css` header and the translation files, in place of the owner's full name. The structured data keeps the full name.
- The footer part holds the Preferred source block after the social icons.
- The "block direct file access" `.log` rule (1.22.1) also refuses a log path with more after it (`debug.log/x`), and the Nginx line in `README.md` matches.

## 1.22.1 (2026-11-22)

A security audit of the theme against the owner's WordPress checklist. No feature removed, no option, hook or identifier renamed.

### Security
- The Theme Options actions (run setup, replace with the shipped article, reset settings, publish ready drafts, unpublish empty pages) refuse a user without the capability with HTTP 403, where they answered 500. They refused before as well; the status now says so to logs, monitors and firewalls. A running setup answers 409, a page that is not a guide page 400.
- The "block direct file access" section the theme keeps in the site's `.htaccess` also refuses `.log` files under `wp-content`, `debug.log` above all. The Nginx rules in `README.md` gain the same line.
- No WordPress version in the page head or the feeds: the generator tag is removed.

### Added
- `tests/admin-actions-test.php`: every admin handler checks a capability before its nonce and before reading the request, every `wp_die()` sends a status, nothing is open to visitors, every REST route has a permission callback.
- `README.md`: the audit's rules and the security headers to set at the server.

## 1.22.0 (2026-11-08)

The table of contents is WP TOC, bundled in the theme, and the theme now needs PHP 8.4.

### Changed
- **PHP 8.4 or later** is required (`style.css`, `readme.txt`). WP TOC needs it; on an older PHP it does not load, administrators see a notice, and pages show no table of contents.
- The table of contents on guide pages and wherever one is placed is drawn by WP TOC 1.1.0 (`wp-toc/`, from https://github.com/menj/wp-toc), bundled unchanged and loaded from `functions.php`. It keeps the theme's look (`.wp-toc*` rules in `css/page-parts.css`, numbered, nested levels indented, links without underlines that turn gold on hover and focus), its place after the In brief box, its H2 headings and three-heading minimum on guide pages, and its title in each language.
- The Contents block prints WP TOC's `[wp_toc]`. `[auto_toc]` keeps working as WP TOC's alias.
- WP TOC's sections join the theme's one JSON-LD graph, as `WebPageElement` nodes in the WebPage's `hasPart`; WP TOC prints no graph of its own. The list carries WP TOC's microdata with the same ids.

### Added
- From WP TOC: the `[wp_toc]` shortcode with `depth`, `min`, `collapsible` and `collapsed`; headings left out with the class `no-toc`; readable anchors for non-Latin headings; smooth scrolling and a scroll margin when a contents link is followed.
- `inc/toc.php` (the glue), `inc/footnotes.php` (the footnote ids, from `inc/contents.php`), `tests/toc-test.php`.

### Removed
- `inc/contents.php`, the theme's own table of contents (1.19.0 to 1.21.0), its automatic guide-page list in `inc/page-parts.php` and `tests/contents-test.php`. Heading ids on guide pages are given as before, so links to sections keep working.

## 1.21.4 (2026-11-09)

New pages now supersede old ones. No feature removed, no option key or identifier renamed. Both data files ship empty, so nothing changes on a site until a pair is added.

### Added
- `inc/supersede.php`, `inc/data/supersedes.json` (old page key to new page key) and a `former` list of earlier slugs on a page's language entry in `inc/data/pages.json`.
- A superseded page answers with a 301 to its replacement, leaves the menus, lists, search, feeds and sitemaps (it joins the unlisted pages, so `noindex` applies), and is moved to the Trash by setup unless it was edited. The 301 goes on working from the Trash. This holds in both languages.
- A published, unedited page under a `former` slug is renamed in place, and the old address redirects. An edited page keeps its address.
- A page key that `pages.json` no longer holds moves to the Trash when it is unedited. An edited one is kept and leaves the registry.
- A chain of replacements (old, newer, current) ends at the page that stays, and with the Unlist Posts plugin active the theme still hides superseded pages from listings and feeds.
- Guards: removals stop when the number of page keys falls more than 10 percent below the last good run, or when `LQ_DISABLE_SUPERSEDE` is true in `wp-config.php`.
- Theme Options, Tools: a dry run of the next setup, a log of the last 100 changes (`lailatulqadar_sync_log`) and a comparison of an edited page with the theme's text.
- `tests/supersede-test.php`, 38 checks, chains and cycles of replaced pages included.
- 38 strings with their Malay (`languages/ms_MY.po`, compiled to `ms_MY.mo`, and `lailatulqadar.pot`).

## 1.21.3 (2026-11-09)

Theme Options audited against the owner's admin design brief at 782 and 375 pixels. The screen was already tabbed, with cards, toggles, range sliders and colour pickers, and those are unchanged. Presentation only: no option key, field name or behaviour changed, and no new text to translate.

### Fixed
- The wide tables on the Dates and Security tabs scroll sideways on a phone but could not take keyboard focus (2.1.1). Each scroll region now takes focus, has a name from an existing heading and shows a focus ring. The "Edited, not updated" table on the Tools tab sat outside any scroll region and widened the page to 449 pixels at 375 pixels. It now scrolls inside its own region.
- The spam-results region on the Security tab stays hidden, and out of the tab order, until a scan finds something. `js/security.js` shows and hides it with its table.
- The page header and footer of Theme Options were `header` and `footer` elements, which axe reads as extra banner and contentinfo landmarks (1.3.1). They are plain blocks now.
- The post-type checkboxes on the Reading tab were 13 pixels (2.5.8) and are 24.

## 1.21.2 (2026-11-09)

Accessibility audit against WCAG 2.2 AA with axe-core at 1280 and 375 pixels on the 29 guide pages in English and under `/ms/`, the search and not-found views, keyboard walks, 320 pixel reflow and text-spacing overrides. No feature removed, no identifier renamed, and no new text to translate.

### Fixed
- In the night window, choosing a start date or a year rebuilt the controls and dropped keyboard focus to the page (2.4.3). `js/night-window.js` now returns focus to the control that had it, and passes it to the other year button when one becomes disabled.
- The start-date choices were 13 pixel radio buttons hidden behind a label. The input now fills its pill, so the control itself is 44 pixels tall (2.5.8). `css/night-window.css`.

### Added
- `tests/a11y-axe.js`, an axe-core run at 1280 and 375 pixels that exits 1 on any violation.
- `RESOURCES.md`, the single record of copyright and asset licences.

## 1.21.1 (2026-11-09)

Mobile-first audit at 320, 360, 375, 390, 414, 480, 768, 1024 and 1280 pixels, in English and under `/ms/`. No feature removed, no class, id or hook renamed, and no new text to translate.

### Fixed
- A breadcrumb whose last item holds one very long unbroken word no longer widens the page on phones (a sideways scroll of up to 267 px at 320 px in the test). `css/mobile.css`.
- The night window's year buttons keep their size in a narrow row and are 44 px square (they were squeezed to 21 px wide).
- The header brand link, search page numbers and the log-in links and "Remember me" label have 44 px tap areas on phones and touch screens.
- The body face (EB Garamond roman) is preloaded, so the header title and the text below it stop moving when the font arrives (layout shift of 0.11 on the About page at 480 px, 0.13 on the front page).

### Added
- `css/mobile.css`, loaded after `front.css`.

## 1.21.0 (2026-11-07)

The front page's reading path is a set of cards. The same design on the English and Malay front pages. No feature removed and no public identifier renamed.

### Changed
- "Read the guide" shows each chapter as a section headed by its number in an eight-pointed star, "Chapter n" (Malay "Bab n") and its title, with a card for each page: its number, a line icon, the title, a one-line summary, the reading time ("Interactive timetable" for the Night Planner) and an arrow. Cards lift and take a gold border on hover and keyboard focus; the motion stops under reduced motion. Palette and radius tokens only, so the night and dawn schemes both follow.
- The section is wide (`alignwide`) in `patterns/front-en.php` and `patterns/front-ms.php`, so three cards sit in a row; its heading and introduction keep the reading width. Home pages that still hold the pattern take the change without setup.
- The icons and the star are geometric line drawings (crescent, book, calendar, niche, lantern, balance), never figures, as `.claude/FARUQI.md` asks of the sites' ornament.
- Bento layout by container query: where a chapter has room, its first page is a full-width feature card laid out across (number and icon on the left, the words on the right) and the other two sit side by side below; on a phone the cards stack. The list keeps its reading order.
- The hero has rounded corners and a faint paper grain behind the verse, light enough to keep its contrast.

### Added (web design trends 2027)
- Focus and motion tokens (`--lq-focus-*`, `--lq-dur-1` to `-3`, `--lq-ease`) and a visible focus ring for anything focusable that has none of its own.
- Native page transitions (`@view-transition`): pages fade and rise while the header holds still, in browsers that support them; nothing moves under reduced motion.
- Instant navigation: `lq_speculation_rules()` (on `wp_speculation_rules_configuration`, `inc/assets.php`) has WordPress prerender the page a visitor points at, in place of a prefetch on click. Where WordPress turns the rules off, nothing is added.
- Balanced wrapping for chapter and card titles; sRGB fallbacks before every `color-mix()`.

### Added
- `lq_page_summary()` (the registry's meta description without its closing call to action), `lq_reading_minutes_cached()` (reading time cached until the page changes), `lq_page_icon()` and `lq_star_svg()` in `inc/helpers.php`. The card classes are `lq-chapter*` and `lq-gcard*` in `css/front.css`.

## 1.20.0 (2026-11-07)

The classical Arabic dictionaries join the sources. Five articles, in English and Malay, cite them on the words they explain. No feature removed and no public identifier renamed.

### Added
- What Is Laylat al-Qadr: Ibn Fāris on the root q-d-r; Ibn Sīda (in Ibn Manẓūr) on *qadr* as the decree of 97:1 and the gloss of the name in hadith; al-Rāghib al-Iṣfahānī on a night appointed for particular matters; al-Liḥyānī on *qadar* and *qadr*.
- Sūrat al-Qadr: al-Rāghib on *tanzīl* against *inzāl* and on the Spirit as Jibrīl; al-Fattinī on the night of peace; the readings *maṭlaʿ* and *maṭliʿ* of 97:5 from Ibn Manẓūr and Ibn Fāris.
- Duʿāʾ: Ibn Manẓūr on *al-ʿAfuww* and al-Rāghib on pardon as removing the sin.
- The Islamic Dilemma: Ibn al-Athīr and Ibn Manẓūr on *muhaymin* and its root ʾ-m-n; al-Rāghib on *taṣdīq*.
- FAQ: *qadr* and *qadar* as two forms of the word.
- Each footnote quotes the Arabic of the entry and links to it on arabiclexicon.hawramani.com under its book. `SSOT.md` sets the citation form; `docs/content.md` has refreshed word and footnote counts.

### Security
- The JSON-LD graph is printed with `JSON_HEX_TAG | JSON_HEX_AMP`, so no string in it, a search term included, can close its `<script>` element.
- Every state-changing handler now checks the capability before the nonce: the two spam-scan AJAX calls, the Search appearance and Guide page boxes, and Tools > Replace with the shipped article (which also no longer reads the page ID before the capability check).
- The Unlisted view reads `post_status` through `sanitize_key( wp_unslash() )`.

### Changed
- Code review against the maintainable-PHP conventions. The Search appearance box and the Unlisted box, column, Quick Edit and Bulk Edit fields print HTML with escaped values in place of strings built inside `echo`. `inc/unlist.php` has a docblock for every function and long array syntax, as the rest of the theme. The one assignment inside a condition (`lailatulqadar_contents_filter()`) is gone. Each of the 82 regular expressions that lacked one has a comment saying what it matches.

## 1.19.1 (2026-11-07)

Two fixes from a check of the whole codebase. No feature removed and no public identifier renamed.

### Fixed
- The Islamic Dilemma article in both languages (`content/en/dilemma.json`, `content/ms/dilemma.json`) lacked the footnotes block, so its seven notes were never shown and the note numbers in its text led nowhere. The block now sits after the article, before the further reading box. Setup gives the corrected text to each page that nobody has edited; `inc/data/seed-history.json` carries the earlier version.
- A footnote cited twice repeated the same id in the page (core writes `id="<note>-link"` at every citation). `lailatulqadar_footnote_ref_ids()` (`inc/contents.php`, on `the_content` at 12) numbers the later citations `-link-2`, `-link-3` and so on; the note's back link keeps pointing to the first. Four pages had such a note.
- `tests/contents-test.php` covers it.

## 1.19.0 (2026-11-06)

A contents list placed by hand, on any page: the "WordPress Table-of-Contents Shortcode Done Properly" plugin by Ikram Hawramani (MIT), built into the theme and reworked. No feature removed and no public identifier renamed.

### Added
- `inc/contents.php`: the `[auto_toc]` shortcode, with the plugin's `tags` (default `h2,h3`) and `title` attributes, so text written for the plugin works unchanged. `title=""` leaves the title out; the list then keeps a name for screen readers.
- `blocks/contents/` (`lailatulqadar/contents`): the same list as a block, with the levels (H2 only, H2 and H3, H2 to H4, H2 to H6), a title switch and an optional title in its settings.
- The list nests by heading level, reads "On this page" or "Kandungan halaman" by the page's language, and uses the contents style of the guide pages. `css/page-parts.css` loads on any page or post that places one, also when the block sits in a synced pattern.
- `tests/contents-test.php`.

### Changed
- On a guide page, a placed list takes the place of the automatic contents list. It does so even when it finds no heading of its levels, so the automatic list never comes back with other levels and another title.

### Fixed (against the plugin)
- The list is built on `the_content` at 29, once the text is rendered. The plugin built it at 99, after shortcodes had run, so the shortcode came out empty.
- Headings keep their ids, quoted or not (`id=intro`); only headings without one get an id, unique on the page. The rest of the text is not re-serialised, so Arabic passes through untouched.
- Nested lists always close, however deep the last heading.
- No style is printed in the head of every page; footnote markers are left out of the list text; in feeds and excerpts the list is left out.

## 1.18.13 (2026-11-05)

The settings and readme speak of the other sites in plain words, and readme.txt names the subfolder favicon step. No feature removed and no public identifier renamed.

### Changed
- The Contextual links tab (the "Other sites" heading, its help text and switch labels), `languages/lailatulqadar.pot`, `languages/ms_MY.po` and the code comments say "the other sites". The `ctx_sister` option keys and the `lq-ctx-sister` ids keep their names.
- `readme.txt` says that a site in a subfolder needs a copy of `favicon.ico` at the domain root, as `README.md` already did.

## 1.18.12 (2026-11-05)

The browser icon set is complete. No feature removed.

### Added
- `images/favicon.svg` (a copy of `lailatulqadar-mark.svg`), `favicon.ico` (16, 32 and 48px, the icon variant of the mark), `icon-192.png`, `icon-512.png` and `icon-maskable-512.png` (the full mark, with the crescent and star, on the night colour) and `site.webmanifest`.
- `lq_default_icons()` adds the manifest link and `theme-color` (#141b2e) and now also runs on the admin.
- `lq_serve_favicon()` answers `/favicon.ico` with the icon: a day's cache and an ETag, with a 304 while it is unchanged, and HEAD gets the headers alone. With a Site Icon, WordPress redirects to it.
- The error pages and drop-ins carry the mark as their tab icon, as a `data:` address, so it shows on any path and in a subfolder install.
- `tests/error-pages-test.php` checks the icon is there and still refuses any file; `tests/htaccess-files-test.php` checks the icon files stay open.

### Changed
- The SVG icon link names `images/favicon.svg` in place of `images/lailatulqadar-mark.svg`, and the icon addresses carry `?ver=` with the theme version.

## 1.18.11 (2026-11-05)

Documentation only. No code, setting or public identifier changes.

### Changed
- The FTP update steps in `readme.txt` and `UPGRADING.md` stage the new folder inside `wp-content/themes/` as `lailatulqadar-new`, with its `.htaccess` files sent first, then rename it into place. On Nginx, which ignores `.htaccess`, they ask for the server rules in `README.md` first. They used to stage it outside the web root, and a rename from there can fail when the two folders sit on different filesystems.
- `.claude/skills/theme-docs/SKILL.md` carries the same rule.

## 1.18.10 (2026-11-05)

The parts of an article page, built into the guide pages (`templates/page.html`), since the site has no blog. No article, setting or public identifier changes. Setup runs once on the version change and finds no article to change.

### Added
- `lailatulqadar/page-details` under the title: Published, Updated (only when the last change falls on a later day), Last reviewed and Reading time, in English or Malay ("Diterbitkan", "Dikemas kini", "Kali terakhir disemak", "Masa bacaan"). Each date carries its Umm al-Qura Hijri date ("10 August 2026 (27 Safar 1448 AH)", "10 Ogos 2026 (27 Safar 1448 H)"), worked out with PHP's intl extension; without intl the dates are left out, so no Gregorian date ever shows without its Hijri date.
- A contents list ("On this page", "Kandungan halaman") after the In brief box, built from the H2 headings when a guide page has three or more. H2 headings on guide pages get an id from their text.
- `lailatulqadar/in-brief`: the In brief box from the new Guide page box, for a guide page whose text has none (the Night Planner, for one). It joins the speakable selectors and the Article `abstract`.
- `lailatulqadar/sources`, "Evidence and sources" ("Dalil dan rujukan"): the verses and hadith the page quotes and the works its notes name, each linked to its note. A work two notes name is listed once, here and in the citation. The ids (`#quote-N`, `#note-N`) are the structured data's, and the Article `citation` now reads the same list (`lailatulqadar_page_sources()`), so the two cannot part. Left off the Hadith and Sources page, which is that list.
- `lailatulqadar/path-nav`: the previous and next published pages of the reading path (the guide menu's `path` set), "Previous" and "Next" or "Sebelumnya" and "Seterusnya".
- The Guide page box on the page editor: "Last reviewed against its sources" (`_lq_reviewed`) and In brief points (`_lq_brief`). A review date also goes into the WebPage as `lastReviewed`.
- `css/page-parts.css`, loaded on guide pages only.

### Changed
- Every table on a guide page, the odd-nights dates table included, takes the `lq-table` style, and its figure is a focusable region named by its caption, so a wide table scrolls from the keyboard.
- The theme is licensed under the GNU GPL version 3 or later (it was version 2 or later). `LICENSE` holds the full text, and `style.css` and `readme.txt` carry the new header lines. The theme images in `images/` follow.
- `.claude/skills/theme-docs/SKILL.md` gains its Licence section.
- `tests/schema-graph-test.php` loads `inc/page-parts.php`.
- `readme.txt` and `UPGRADING.md`: the temporary folder for an FTP upload sits outside the web root, so no visitor can reach a theme or a WordPress core still uploading.

## 1.18.9 (2026-11-05)

Documentation only. No page, setting or public identifier changes. Setup runs once on the version change and finds no article to change, and the error pages are written again with the new version.

- New `README.md` at the theme root: the technical entry point for developers and hosts. It covers the boot sequence, the build, test and release commands, the settings, the filters and constants, the upload guard, the exact `.htaccess` sections with their Nginx equivalents, the error pages, multisite, SEO and performance, and links every reference in `docs/`.
- `readme.txt` covers installing and updating over FTP: hidden files shown, a temporary folder and a rename, and never WordPress core without `wp-config.php`. It gains an Updating section, two FAQ answers and an upgrade notice, and its changelog keeps the last three releases, with the full history here.
- `readme.txt` and `docs/settings.md` are served to visitors, so they no longer call the other sites the guide links to sister sites of a network.
- `UPGRADING.md` gains the general update steps, notes for 1.18.5 to 1.18.9, which it lacked, and a roadmap.
- `SSOT.md` names `inc/draft-links.php`, `templates/page-home.html` and the five documents in the file map. Its first plan is now a record of milestones: the two open rows (the verse and duʿāʾ blocks with the glossary, and the pre-season review) moved to the roadmap. It gains the public wording rule, a release checklist and the credits that must stay.
- `tests/htaccess-files-test.php` checks that the theme `.htaccess` refuses `README.md` too.
- `.claude/skills/theme-docs/SKILL.md` holds the documentation standard, and `.claude/CLAUDE.md` points to it.

## 1.18.8 (2026-11-05)

No feature removed and no public identifier renamed.

- A live Apache 2.4 check (mod_php, the site at the domain root and in `/blog/`, each with and without mod_alias) found the theme had no web server rules beyond "Block xmlrpc.php". `.git/config`, `.claude/`, `tests/`, `bin/`, `docs/*.md`, `CHANGELOG.md`, `SSOT.md`, `UPGRADING.md`, theme PHP such as `functions.php`, and the core files `wp-settings.php`, `wp-config-sample.php`, `wp-config.php`, `readme.html`, `wp-admin/install.php`, `wp-admin/includes/*.php` and `wp-includes/**.php` all answered 200 (41 of 75 paths wrong).
- The theme folder now ships an `.htaccess`, as the sister themes do. It refuses dot entries (`.well-known` stays open), theme PHP, `tests/`, `bin/` and `docs/` with mod_alias and again with mod_rewrite, plus `FilesMatch` sections for theme PHP, dot files and Markdown files by name, and an Apache 2.4 `<If>` for dot folders. `tests/.htaccess`, `bin/.htaccess` and `docs/.htaccess` refuse every request into their folder. `docs/settings.md` and `readme.txt` stay open, since the Theme Options footer links to them.
- `lq_sec_sync_htaccess()` keeps a second section, "Lailatul Qadar: block direct file access", beside "Block xmlrpc.php", and `lq_sec_remove_htaccess()` takes both out on a theme switch. It answers 403 for PHP in `wp-includes` (except `js/tinymce/wp-tinymce.php` and `ms-files.php`), `wp-admin/includes` and the themes folder (the parent theme's too), for `wp-config.php` in the core folder and the one above it, `wp-settings.php`, `wp-config-sample.php`, `wp-admin/install.php` and `readme.html`, for `.git*` and `.claude` path segments, and for the theme's `tests`, `bin` and `docs` (but `docs/settings.md`). The rules carry the site's folder prefixes. `LQ_BLOCK_DIRECT_FILES` false leaves the section out.
- After the change all 82 request paths in each of the 4 setups answered as expected, `xmlrpc.php` answered 200 with XML-RPC allowed, and the theme's 403 page was served. On the scratch site the sync wrote both sections, a second sync left the file as it was, and the removal emptied both. `tests/htaccess-files-test.php` checks the lines and the theme's own files.

## 1.18.7 (2026-11-05)

- A theme caught half uploaded answers 503 instead of a fatal error. The owner uploads over FTP one file at a time. `functions.php` now checks every file it loads is readable before any loads (it cannot guard itself, since PHP parses it before any of it runs), and loads them inside a `try`, so a missing file or a half-written one (a `ParseError`) gives visitors a short "Back shortly" page, in English and Malay, with `Retry-After: 300` and `noindex`. The error log gets one line per problem every ten minutes. The login screen (known by its path, not by a query that holds the word), AJAX, cron and WP-CLI go on, and the admin sees the notice only when a file broke part-way through loading (`lq_incomplete_theme()`). `inc/settings.php`, which loads in the admin only, is checked and caught like the rest. Checked on the scratch site with a file moved away and with a truncated file: 503 for the home page, 200 for `wp-login.php`.
- The new `inc/hardening.php`:
  - Visitors who are not logged in get no `/wp/v2/users` routes (404), and `?author=N` gives them a 404 where WordPress would redirect to the author's address and so name the account. Logged-in editors keep both.
  - Scanner probes get a short 404 on `init`, before the query, the template and the 404 logging. These are requests for PHP files that are not WordPress's entry points (`admin.php`, `info.php`, `wp_filemanager.php` and the like) and for dot files (`.env`, `.git/config`). In October the logs show about 15,000 404s, most of them these. Each one rendered the full 404 page, about 41 KB. `.well-known` stays open, apart from PHP files in it. WordPress's entry points are matched as WordPress names them, so `/WP-LOGIN.PHP` counts as a probe. A path with a real file behind it, such as a plugin's own PHP endpoint that loads WordPress, is never cut short.
  - `tests/hardening-test.php` covers 30 paths and the REST routes (32 checks).
- Every PHP script in `tests/` and `bin/` exits unless it runs from the command line.
- XML-RPC was already off (Security tab, on by default).

## 1.18.6 (2026-11-05)

- The header and the footer each hold a language switcher, and both navigation landmarks were named "Language" ("Bahasa" on Malay pages), which axe reports as `landmark-unique`. The block takes a `context` attribute; the footer part sets it to `footer`, and that landmark is named "Footer language links" ("Pautan bahasa di kaki halaman"). The header's keeps "Language" ("Bahasa"). A footer part saved in the Site Editor before this version has no context; a switcher inside the footer template part takes the footer name anyway (`lq_enter_footer_part()` and `lq_leave_footer_part()` in `inc/blocks.php` track that part while it renders). Any other switcher after the first, one placed in a page's content, is numbered: "Language links 2" ("Pautan bahasa 2"). axe is clean on both front pages, a guide page, search and the 404 page at 1280px and 375px.
- `docs/blocks.md` records the attribute.

## 1.18.5 (2026-11-05)

- The front page reads as one story. The reading path on both front pages is split into 4 chapters from `inc/data/path-chapters.json`: what the night is, when to look for it, how to keep it, and the questions and evidence behind it. One CSS counter runs through them, so the pages keep their numbers 1 to 12, and each list carries its `start`. The order of the pages is the registry's and is unchanged.
- The guide menu block takes a `chapters` attribute (default off; "Split into chapters" in the editor). `lq_path_chapters()` reads the file and `lq_path_groups()` groups the path; when the two do not line up (a page added to, missing from or out of order in the path), the plain list is shown. `tests/path-chapters-test.php` checks that the chapters cover the path exactly and the fallbacks. `lq_menu_items()` items also carry their page `key`. The 404 page and the empty search keep the plain list.
- The intro under "Read the guide" names the 4 chapters, in English and Malay.
- `docs/blocks.md` records the front page's arc; `SSOT.md` lists the new data file.

## 1.18.4 (2026-11-05)

- The static 403, 500, 502, 503 and 504 pages work on a site in a subfolder. `lailatulqadar_error_install()` also writes a copy of each into `wp-content/lailatulqadar-errors/` with the site's name and home address (`lailatulqadar_error_static_files()`, `lailatulqadar_error_file_source()`). The automatic install, the admin check, the status table and `lailatulqadar_error_remove()` cover these copies as they cover the drop-ins. `lailatulqadar_error_htaccess_snippet()` points at that folder. `errors/` stays as the copy for a site at the domain root.
- `CLAUDE.md` and `FARUQI.md` moved into `.claude/`. `.gitattributes` export-ignores `/.claude` in place of the `CLAUDE.md` line, so `FARUQI.md`, which had no entry, no longer ships in the zip either.
- `lailatulqadar_error_install()` puts a new file in place with a hard link, which fails when a file has appeared since the check, and checks an existing file again just before the swap. A file someone else wrote in the meantime is never replaced.
- `docs/settings.md` says what the static pages carry on a network and to take the `.htaccess` lines out after a theme switch.
- `tests/error-pages-test.php` covers the static copies, with the `.htaccess` lines under a subfolder.

## 1.18.3 (2026-11-05)

- The error drop-ins no longer wait for the button. `lailatulqadar_error_auto_install()` runs `lailatulqadar_error_install()` on `after_switch_theme`, and `lailatulqadar_error_maybe_install()` runs it on `admin_init` for a user with `edit_theme_options` when a file is missing, is another theme's leftover, or was written for another version, site name or home address (option `lailatulqadar_error_pages_fingerprint`). Install error pages stays.
- A drop-in another theme left behind, marked "Written by the ... theme; safe to delete", is replaced at install (`lailatulqadar_error_is_other_theme()`, state `theme`). A file without such a mark is still never touched.
- `inc/error-pages.php` is loaded on every request, no longer only in the admin, so activation can write the files from the first front-end load and a switch from WP-CLI removes them.
- `lailatulqadar_error_remove()` on `switch_theme` deletes the drop-ins that carry the theme's marker, and only those.
- `errors/504.html` (gateway timeout) in the design of the 502 page, with a Malay line, and an `ErrorDocument 504` line on the Tools tab and in `docs/settings.md`.
- `tests/error-pages-test.php` covers the automatic install, the replacement, the removal and the 504 page.

## 1.18.2 (2026-11-04)

- The front end no longer presents other sites as related to this one. Every link stays where it was, on the same subject words.
  - Start (`content/en/start.json`): "From the wider network. Sister sites cover related ground in depth:" reads "Further reading. Three subjects close to this guide are treated at more length:". Malay (`content/ms/start.json`): "Daripada rangkaian laman kami. Laman-laman saudara membincangkan topik berkaitan dengan lebih mendalam, dalam bahasa Inggeris:" reads "Bacaan lanjut. Tiga topik yang dekat dengan panduan ini dibincangkan dengan lebih mendalam dalam bahasa Inggeris:".
  - Islamic dilemma (`content/en/dilemma.json`): the lead says "Readings of the Islamic dilemma from other angles are listed at the end." and the closing box is labelled "Further reading on the Islamic dilemma", in place of "Sister sites treat ..." and "The Islamic dilemma across the network". Malay: "Bacaan tentang dilema Islam dari sudut yang lain disenaraikan di bahagian akhir." and "Bacaan lanjut tentang dilema Islam (dalam bahasa Inggeris)", in place of "Laman-laman saudara ..." and "Dilema Islam dalam rangkaian laman kami".
  - FAQ (`content/en/faq.json`): "A sister site explains" reads "A longer explanation sets out", twice. Malay: "Sebuah laman saudara, dalam bahasa Inggeris, menerangkan" reads "Huraian yang lebih panjang dalam bahasa Inggeris menerangkan", twice.
- The structured data names one author on every page: a Person node, `#author` at the site root, named "Mohd Elfie Nieshaem Juferi", with `url` `https://menj.bio` and `sameAs` ending in `https://menj.bio`, after the profile URL from the settings where one is set (`lq_schema_author_node()`, `lq_schema_with_menj()` in `inc/schema.php`). The Article, every WebPage and the About page's `mainEntity` point to it by `@id`. Under Rank Math, `lq_schema_one_author()` points every `author` in the merged graph to the same node and drops the Person Rank Math made for the WordPress user, keeping its `sameAs` entries. The publisher stays the site. Nothing visible changes, and stored settings are untouched; the Author name field is kept, and its help text says it is no longer read.
- `tests/schema-graph-test.php` checks, on every graph with and without Rank Math: one author Person with that name, url and sameAs; every `author` pointing to it; and an author on every Article and WebPage.
- Unedited pages take the new text on the first admin visit after the update; an edited page is left alone and listed on the Tools tab as "Edited, not updated". `inc/data/seed-history.json` is rebuilt so the previous versions count as unedited.

## 1.18.1 (2026-11-04)

- The Malay line on the 404 page reads "Halaman tidak ditemui. Alamatnya mungkin telah berubah. Cari dalam panduan atau pilih salah satu halaman di bawah." It said "halamannya", which pointed at the wrong noun. The line sits in `templates/404.html` only; no `.po` entry carries it.
- `tests/error-pages-test.php` checks the line.

## 1.18.0 (2026-11-04)

Error pages for the moments WordPress cannot build a page, and a fuller 404 page. No feature, option key, handle, block or shortcode was removed or renamed.

- `inc/error-pages.php` (admin only) writes `wp-content/maintenance.php`, `php-error.php` and `db-error.php` when an administrator presses Install error pages on Theme Options > Tools. The handler checks `manage_options` and a nonce, writes each file to a temporary name and renames it, and on a network writes from the main site only. The theme never writes them on its own.
- Each file carries the marker `Lailatulqadar error page drop-in` and its kind. A missing file or one with the marker is written; any other file is left alone. The table on the tab reads not installed, installed, outdated or another file left alone.
- `maintenance.php` sends 503 with `Retry-After: 600`. `php-error.php` sends 500, "Something went wrong". `db-error.php` sends 503 with `Retry-After: 600`, "We cannot reach our database". All three send `X-Robots-Tag: noindex`, the robots meta tag and `no-store`.
- `inc/error-page-html.php` builds the pages: the night ground and gold of the guide, the lantern mark inline, EB Garamond, a Malay line under the English (`lang="ms"`), and a light version for a light system setting. Inline style and no WordPress function, so a page shows with the theme half uploaded or the database down. Titles read `<page> | Lailatulqadar`.
- `errors/403.html`, `500.html`, `502.html` and `503.html`, built by `bin/build-error-pages.php`, for the web server's `ErrorDocument` lines, which the Tools tab lists.
- The 404 template has a search field (`lq-search-form lq-404__search`) above the guide menu, and the 404 page sends `noindex, follow` (`lailatulqadar_404_robots()`).
- The titles of guide pages not yet published ("Coming soon" in the guide menu, which the 404 page lists) reached 4.39:1 on the night ground at 75 per cent opacity. They are at 85 per cent, above 4.5:1.
- `tests/error-pages-test.php` checks the statuses, headers and wording, runs each file without WordPress, checks the installer against foreign and outdated files, and compares `errors/` with the builder.

## 1.17.0 (2026-11-04)

The features of four plugins, built into the theme on the owner's brief. None of the four existed in the theme before. The progress bar, unlisted pages and search addresses turn themselves off while their plugin is active, so the two never run together; the icon pack is a set of files with no code to clash with. No feature, option key, handle, block or shortcode was removed or renamed.

- Social icons. Ten inline SVGs from the Minimalist Social Icons Pack 2.8 sit in `images/social/`, one path each, marked `aria-hidden`. Each link carries an `aria-label` in the page language ("YouTube profile", "Profil YouTube"), `rel="me"`, a visible focus ring and a 40px target. Colours come from `--lq-social-color` and `--lq-social-hover`, which follow the scheme. The `lailatulqadar/social-icons` block sits in the footer part; the "Social icons" pattern and the `[lailatulqadar_social_icons]` shortcode place it anywhere else. `css/social-icons.css` loads only when a profile is set, and in the editor as the block's editor style.
- Reading progress bar on single views (`inc/reading-progress.php`, `js/reading-progress.js`, `css/reading-progress.css`). On or off, colour (empty follows the accent), height from 2 to 8px, top or bottom, and the post types (pages by default). One passive scroll listener paints once per animation frame, and a ResizeObserver repaints when the page height changes. It reads 0 at the top of the content and 100 at its end. Transitions stop under `prefers-reduced-motion`. At the top it sits below the admin bar. It is `aria-hidden`, because it repeats the scroll position and a live progressbar would talk on every scroll. It never shows on the language homes.
- Unlisted pages (`inc/unlist.php`, `js/unlist-admin.js`). Every behaviour of Unlist Posts & Pages 1.2.1: an Unlisted box in the editor sidebar, Quick Edit, Bulk Edit, the Unlisted column, post state and "Unlisted (n)" view, exclusion from listings, adjacent links and `wp_list_pages()`, noindex through `wp_robots` (Yoast's robots array emptied) and `rank_math/frontend/robots`, and the admin-referer AJAX rule. The theme also drops unlisted pages from the core sitemap, the Rank Math sitemap, the image sitemap, `get_posts()` lists and REST collections for visitors. Each page carries a flag (`_lq_unlisted` meta), and `lailatulqadar_unlisted_posts` is rebuilt from the flags on every change, so two saves at once cannot drop each other. The plugin's `unlist_posts` is kept equal to it. A list the plugin saved is imported on the first request, front end included, and mirrored again whenever the plugin changes it. While the plugin is active the theme still drops its IDs from the core, Rank Math and image sitemaps, which the plugin leaves alone.
- Search addresses (`inc/search-permalinks.php`). `/?s=term` answers 301 to `/search/term/`. An empty search is left alone, `?paged=2` keeps its page (`/search/term/page/2/`), and every other argument stays, `?lang=ms` and arrays such as `post_type[]` included. The base goes through `sanitize_key()` and may not take a language prefix or a guide page slug. The base is set in the new tab and, as the plugin had it, in Settings > Permalinks; a base saved by the plugin seeds the setting once, and a later save in the theme wins. Rewrite rules flush once per theme version or base change; the marker is written only once the stored rules hold the search rule, so a failed flush is retried and a good one never repeats.
- A Reading and sharing tab in Theme Options holds the settings, with the existing toggle, slider and colour-picker rows. New keys in `lailatulqadar_settings`: `rpb_*`, `social_*`, `pretty_search`, `search_base`.
- `tests/unlist-test.php` and `tests/search-permalinks-test.php`.
- No article changed, so `inc/data/seed-history.json` is unchanged.

## 1.16.0 (2026-11-04)

An upgrade pass under the owner's theme upgrade rules of 4 November 2026. The theme folder keeps its name by the owner's decision. I checked every rule in a local WordPress 7.1.4 with Twenty Twenty-Five 1.5, SQLite and `WP_DEBUG` on, across the front end in both languages, the editor and every settings tab. No notice, warning or deprecation appeared before or after. No feature, option key, handle, block or shortcode was removed or renamed.

- Theme Options is a card layout. A header carries the icon, title, a one-line description and the version badge; a footer links the settings reference, the readme and support. Field rows put the label on the left and the control on the right, and stack at 782px.
- The tabs are an ARIA tablist. The light panels are all on the page and open without a reload; the arrow keys, Home and End move between tabs, and the address keeps `?tab=` so a save returns to the same tab. The script sets the roving tabindex, so without JavaScript every tab is still a link in the Tab order.
- The General, Search, Security and Tools panels run report queries, so they render only as the open tab (`lailatulqadar_tab_is_heavy()`). Elsewhere each holds a link, and the tab opens with a full reload; the arrow keys only move focus onto such a tab, and Enter, Space or a click opens it. The Security script and styles load only with the Security tab.
- Saving a tab keeps any field the tab did not render. With an SEO plugin active, the Search tab prints no verification inputs, and saving it used to clear both codes.
- Failed-login names and IP addresses older than 24 hours are now deleted from `lq_security_failed` whenever it is read, as well as on the next failure.
- Every two-valued setting is a toggle switch (`role="switch"`): the contextual-link, featured-image and five security switches, and the visitor light and dark switch, which was a select. The link caps are range sliders with their value shown beside them. The two accents use wp-color-picker in a grid, with the live preview kept. The scheme picker stays as three selector cards with an active border.
- Each panel's form prints its own nonce and referer without element IDs, and every button has its own ID, so the page has no duplicate IDs. Saving, the Tools actions and the Security actions keep their nonces and capability checks; the sanitiser is unchanged.
- Settings assets load on the Theme Options screen only, by its hook suffix (`lailatulqadar_options_enqueue()`); the Security script and styles load there with them.
- Screen notices use `wp_admin_notice()` and can be dismissed. The setup notice on other screens links to the Tools tab.
- Status badges and the account links in the Security tables keep a 24px target (axe `target-size`).
- `add_theme_support()` for `title-tag` and `automatic-feed-links`. The retired blog still strips the feed links from the head.
- `js/vendor/adhan.js`, the unminified adhan 4.4.6 bundle, sits beside `adhan.min.js` (the npm package's `adhan.umd.js`; the minified file matches the package byte for byte). It loads when `SCRIPT_DEBUG` is on.
- `languages/lailatulqadar.pot` and `ms_MY.po` regenerated with WP-CLI. The deleted `blog-title` pattern is gone from both, the existing Malay strings are kept, `ms_MY.mo` is rebuilt, and a JSON file carries the Malay strings of the editor script. Four JavaScript strings with placeholders gained translator comments.
- `bin/__pycache__` left the repository. A `.gitignore` keeps it out, and `.gitattributes` leaves `.github`, `bin`, `tests` and `CLAUDE.md` out of `git archive`.
- readme.txt gains Features, Usage (per tab), Privacy, Upgrade Notice and licence lines for the theme's own images; a garbled sentence in the description is fixed. docs/settings.md lists every tab.
- No article changed, so `inc/data/seed-history.json` is unchanged.

## 1.15.1 (2026-11-04)

A mobile and accessibility pass, made under two briefs from the owner dated 4 November 2026: the mobile-first theme audit and the WCAG 2.2 AA implementation policy. I rendered seven pages in a local WordPress with Twenty Twenty-Five 1.5 at nine widths, from 320 to 1280px, and ran axe-core on each at 375 and 1280px. Tablet and desktop render as before; every rule below sits under `max-width: 600px` except the focus ring.

- The footer menu ran 12px past a 320px screen (27px in Malay). It had picked up the header's one-row scrolling list. On phones it wraps again.
- Footer links on phones were 17px tall. They are now 44px tall, and so is the light and dark switch (it was 36px).
- Tables on phones dropped their 32rem minimum width. The cells wrap, so the tables fit and no longer scroll inside a frame a keyboard could not reach (axe `scrollable-region-focusable`, WCAG 2.1.1). The frame still scrolls if a cell cannot wrap.
- The header cells of the odd-nights table carry `scope="col"`.
- The search field had only a border colour change on focus. It now has the same 2px ring as every other control (WCAG 2.4.7).
- The header and footer parts were a `<header>` inside the template part's `<header>`, and the same for the footer, so screen readers heard two banners and two content-info landmarks. The inner groups are now `<div>` elements with the same classes.
- Image credits on phones went from 12px to 13px.
- No article changed, so `inc/data/seed-history.json` is unchanged.

## 1.15.0 (2026-11-03)

On 3 November 2026 the owner decided that the site has no blog. Posts are retired.

- Removed `templates/home.html`, `archive.html` and `single.html` and the `lailatulqadar/blog-title` pattern. `templates/index.html` now shows a title and content, as `page.html` does, so the fallback view no longer lists posts.
- New `inc/no-blog.php`. It drops the post templates from the editor and the template hierarchy, so the parent's blog home and Site Editor copies are gone too.
- The blog home, single posts, date, author, category and tag archives and all feeds answer 301 to the language home (/ms/ for Malay). Feed links are gone from the head.
- Posts leave the core sitemap, the image sitemap and the Rank Math sitemap; Rank Math also drops categories and tags.
- Setup runs a one-time migration (`lailatulqadar_blog_retired`, version 1.15.0). It clears the posts page and removes any post template a page was given. A second run does nothing. The page that was the posts page keeps its content; its ID goes into `lailatulqadar_former_posts_page`, and its address answers 301 to its language home.
- A post with no language mark under /ms/ goes to the Malay home.
- New `tests/no-blog-test.php` checks the removed files, the template filter, every redirect, the sitemap filters and the migration.
- The 410 for trashed spam and the admin menu are unchanged. No article changed, so `inc/data/seed-history.json` is unchanged.

## 1.14.0 (2026-11-03)

- Each Qur'an reference under a verse (`.lq-verse cite`) and under the front-page ayah (`.lq-ayah cite`) opens with the owner's pixel book (`images/book-open.webp`, styled in `css/front.css`). Each is animated WebP drawn at its own pixel size, for decoration only; the link text is unchanged. Readers who ask for reduced motion see a still first frame.

## 1.13.0 (2026-11-03)

On 3 November 2026 the owner ruled that the site keeps every schema.org type that describes a page, whether Google shows a rich result for it or not. A type goes on a page only when what it describes is on that page.

- Rank Math: `lq_rank_math_json_ld()` runs on `rank_math/json_ld` at priority 99 and folds the theme's nodes into Rank Math's graph (`lq_sc_merge_graph()`). A node whose `@id` Rank Math already has fills only the properties Rank Math left empty. The theme's WebSite, publisher, WebPage, breadcrumb and Article join Rank Math's nodes of the same kind, and every reference follows them, so `#article` becomes Rank Math's `#richSnippet`. Before this release the theme printed nothing under Rank Math and its nodes were lost. Under any other SEO plugin it still stands aside.
- New `inc/schema-content.php` reads the stored block markup, and only the classes the articles and blocks set: question headings, numbered step lists, table captions, `lq-verse` and `lq-hadith-card` figures, `lq-figure` diagrams, the "In brief" box, photo blocks and the core footnotes.
- FAQPage: a page with three or more H2 questions, each with its answer, adds FAQPage to its WebPage with every Question in `mainEntity`. Today that is the FAQ in both languages, 17 questions each.
- HowTo: an ordered list under an H2 whose items each open with a bold step name. The start page ("If you only have a few minutes") and the worship page ("A step-by-step plan for one night") qualify.
- Event: a page that shows a Ramadan date (a dated `[lq_ramadan]`, the odd-nights table or the night window) gets the month as an Event, with the dates of the Umm al-Qura table or the settings override and the day-later start in its description. The odd-nights table adds an ItemList of the five odd nights as Events, from the evening each begins. The night window adds the last ten nights. No location is given, since the pages show none.
- Images: every photograph a page places is an ImageObject with its address, size, caption, alt text, credit line, creator, licence deed, source page and copyright holder (left out for public domain and CC0). The page's lead photograph is `primaryImageOfPage` and `representativeOfPage`, and the Article's image when no featured image is set. SVG diagrams are ImageObjects created by the site.
- Footnotes that name a source (a link, a number, volume, page or edition) are the Article's `citation`, each a CreativeWork. Commentary notes are left out.
- Scripture: each verse is a Quotation of the Arabic text, part of its surah (Chapter) of the Qurʾān (Book). Each hadith card is a Quotation, part of its collection with its number when the card's footnote gives them, and its grading as a PropertyValue when the note states one. The translation shown beneath is a second Quotation with `translationOfWork`.
- Tables with a caption are Table nodes, with the header cells as `about`.
- `lq_sc_tables()` finds a table figure wherever `class` sits among its attributes. Before the fix a `style` or `id` after `class` hid the figure, and its caption was lost.
- The odd-nights table exists only once its block renders, since the stored content holds a block comment. `lq_schema_table_markup()` adds the block's rendered output before the tables are read, so the table and its caption on the when and last-ten-nights pages become a Table node. The test stubs now render the block, with a `style` and an `id` after `class`, and the test expects that Table on both pages in both languages.
- Page frame: WPHeader, WPFooter, and a SiteNavigationElement for the guide menu and the footer menu with each link. The WebSite has a SearchAction (Malay searches keep `lang=ms`). Search and archive views are SearchResultsPage and CollectionPage. The contact page is a ContactPage; About is AboutPage as well as ProfilePage. `speakable` names the page title and the "In brief" box.
- Article details: word count, abstract (the "In brief" box), free access, copyright year and holder as the footer shows them, access modes and accessibility features, section and keywords on posts.
- Translations: an English article has `workTranslation` pointing to the Malay article, and the Malay one `translationOfWork` back.
- New `tests/schema-graph-test.php` renders all 32 pages, with and without a sample Rank Math graph, against stubs in `tests/stubs/wordpress.php`. It checks that the JSON parses, every `@id` is unique, every reference resolves, required properties are there, the expected nodes appear and nowhere else, and the merged graph has one WebSite, WebPage and Article. Set `LQ_SCHEMA_VOCAB` to the schema.org vocabulary file to check every type and property against it.
- No article changed, so `inc/data/seed-history.json` is unchanged.

## 1.12.1 (2026-11-03)

- `inc/data/network-links.json` takes the new addresses on the sister sites. On 3 November 2026 the owner ruled that no address on the network carries a verse number, a count or a year, and each site answers its old addresses with a 301. Best of Islam drops the counts from its article addresses, murtadd.org moves its Qur'an 4:34 rebuttal to `/rebuttals/quran-wife-beating-verse-in-context/`, and the Abrahamic Religions, Compelling Evidence and injil.help paths follow their earlier renames. The file is the same in all seven themes again.
- No address on this site carries a digit, so none moves.

## 1.12.0 (2026-11-03)

Brings the theme in line with Google's SEO Starter Guide and its list of supported structured data features.

- Titles under Rank Math: `lq_rank_math_title()` runs on `rank_math/frontend/title` after the `[lq_ramadan]` expansion. It keeps Rank Math's text as the page part, swaps any site name and separator at the end for " | Lailatulqadar", and cuts a long page part at a word, so every title stays under 60 characters. The separator set in Rank Math is read from its settings (`lq_rank_math_separator()`), so a custom one such as "/" is stripped too.
- Meta descriptions on posts (the excerpt, else the first 40 words) and on category, tag and term archives (the term description), cut at a word to 130 characters. Pages keep their stored description.
- Canonical link on term, post-type and posts-page archives, page number included. WordPress already prints one on single posts and pages.
- Article structured data always has an image. A page with no featured image takes its lead photograph from `inc/data/images.json` at the largest width, and any other post takes the first photograph of its `lailatulqadar/photo` blocks, else the site mark.
- Image sitemap at `/image-sitemap.xml` (`inc/image-sitemap.php`): every published page and post with its featured image and the photographs in its `lailatulqadar/photo` blocks, resolved as the block renders them: a block with an empty key takes the page's own. Posts are read in batches of 200, so none is dropped. robots.txt names it. It stands down while an SEO plugin is active.
- No article changed, so `inc/data/seed-history.json` is unchanged. Setup runs once for the new version.

## 1.11.2 (2026-11-02)

- Content, English: the articles now follow the owner's writing style. In `last10`, `signs` and `sources`, 6 sentences and table cells that denied one reading before giving another now state the claim alone; the observation of the 17th night still reads as a later person's, with no saying of the Prophet ﷺ in it. "Offers a" (`last10`) and "highlight" (`planner`, and the chart titles in `start` and `when`) give way to plain verbs. Quotations, translations, facts, citations and footnote numbers are unchanged. The Malay articles are untouched.
- `inc/data/seed-history.json` rebuilt with `bin/build-seed-history.php`, so pages seeded from 1.11.1 and earlier still count as unedited and take the new text when setup runs for 1.11.2.

## 1.11.1 (2026-11-01)

- Security, spam gate: a post is exempt only when it carries the theme's seed markers (`_lq_seed_hash`, `_lq_key`, `_lq_lang`) or the request is the theme's own seeding run (`$GLOBALS['lq_seeding']`, set by `lq_run_setup_locked()` and the Tools tab's replace button). A title and slug from `lq_page_definitions()` no longer exempt a new post, so a remote caller cannot copy a guide page's title and slug, or reuse a deleted one. Content created through WP-CLI now counts as published from outside the editor. Private posts are logged as flagged but no longer changed to Pending.
- Security, detector: every pattern carries the `i` and `u` flags, so uppercase Cyrillic is caught without mbstring. `tests/security-detector-test.php` fails when `inc/data/pages.json`, `inc/data/images.json` or a content file is missing or invalid JSON, and checks an uppercase Cyrillic sample.
- Security, counts: past days' tally rows are folded by subtracting the value read and deleting the row only when nothing is left, so an increment that lands in between is kept. The report shows 30 days, today included.
- Security, failed logins: rows older than 24 hours are left out of the notice and the report, and an account's count starts again once its first failure is more than 24 hours old.
- Security, .htaccess: the state is recorded as written only when `insert_with_markers()` succeeds, otherwise as unavailable.
- Security, 410 Gone: trashed spam reached as `/?p=ID` also answers 410.
- Security tab: the "Move selected to Trash" button stays disabled while a scan or a trash run is going, whatever the checkboxes say.

## 1.11.0 (2026-11-01)

- Security: refused XML-RPC requests, forged Jetpack claims and failed logins are now counted with one small atomic row per event and day (`lq_sec_tally()`), folded into `lq_security_counts` once a day by `lq_sec_counts()`, instead of rewriting the thirty-day counts option on every request under attack.
- New Security tab (Appearance > Theme Options > Security), ported from the Abrahamic theme 2.87.0 after the October 2026 attack on the sister site abrahamic-religions.com: XML-RPC password guessing from 701 rotating addresses under forged "Jetpack by WordPress.com" user agents, a correct password found, then a casino spam post every 18 to 20 minutes through `wp.newPost` under the owner's own account. Code in `inc/security.php` and `inc/security-detector.php`, loaded on every request; `js/security.js` and `css/security.css` load on the Security tab only.
- Remote publishing, all on by default (`sec_xmlrpc_off`, `sec_app_passwords_off`, `sec_rest_lock`): XML-RPC answers 403 and is counted per day, not logged per request; on Apache a "Block xmlrpc.php" section (the marker shared by the sister themes) is kept in .htaccess and removed when the switch is off or the site moves to a theme outside the network. Application passwords are off. A REST write by a logged-in user must come from a cookie session with a valid `wp_rest` nonce; the block editor, the media modal and Rank Math pass, and anonymous requests and all reads are unchanged. The theme registers no REST routes, AJAX actions for visitors or front-end forms of its own, so nothing it does is affected. Passwords sent through XML-RPC are refused even when XML-RPC is switched back on, with an admin notice. Failed logins are counted by account name.
- Spam gate (`sec_spam_gate`): a post or page that reads as gambling spam, or is published from outside the editor (XML-RPC, REST with an application password), is saved as Pending and logged. Pages the theme seeds are exempt: those carrying `_lq_lang`, `_lq_key` or `_lq_seed_hash`, and a page setup is creating whose title and slug are in `lq_page_definitions()`. The gate and the scan look at posts and pages only; the theme has no custom post types.
- Clean-up: a batch scan (100 at a time) and a trash tool that never deletes permanently; 410 Gone for trashed spam (`sec_gone`); spam categories deleted on request only (the theme seeds no categories); buttons to revoke every application password and log out every session; reports (attacks per day, accounts being guessed, posts per day, burst publishing, guide pages with gambling links) and the security log.
- Emergency switch: `define( 'LQ_SECURITY_LOCK', false );` in wp-config.php turns the three remote-publishing locks off without changing the settings.
- `tests/security-detector-test.php` (run `php tests/security-detector-test.php`) scores every article in `content/`, every page title, slug, SEO title and description, every pattern, template and part and the image credits: all score 0, as do religious and historical words such as Bethlehem, Bethel, alphabet, bet and Beth in the Hebrew letters, stake, review, bonus and slot. Every attack sample flags. Brand names match as whole words only.
- Night Planner (English): new section "A checklist for each night", which hangs the step-by-step plan from Prayer and Worship on the planner's three times (sunset, the last third, dawn). The When Is and FAQ pages already promised that the planner "turns this into a checklist"; the page now carries one. No new facts: every step is taken from the Prayer and Worship page.
- The Last Ten Nights of Ramadan (English): one sentence in the introduction on counting the last ten days with their nights, each night beginning at sunset before its day (as set out in When Is Laylat al-Qadr?).
- Both pages were unedited on existing sites if they still match `_lq_seed_hash` or `inc/data/seed-history.json`, so setup refreshes them; the previous versions were already recorded in `inc/data/seed-history.json` (rebuilt with `bin/build-seed-history.php` and merged with the existing hashes).
- Merged with 1.9.18: the Last Ten Nights sentence is re-applied to the 1.9.18 text; `inc/data/seed-history.json` rebuilt (union); `tests/security-detector-test.php` defines `LQ_DIR`, which `lq_page_definitions()` now needs to read `inc/data/pages.json`.

## 1.9.18 (2026-10-31)

- Title tags (`inc/seo.php`, `inc/setup.php`): every title tag now reads `<page title, keyword or description> | Lailatulqadar`, in both languages, and stays under 60 characters. The registry's title tags (`inc/data/pages.json`) were shortened to page parts of 43 characters at most (26 of 32 changed), keeping each page's focus keyword; the theme adds " | Lailatulqadar" (`lq_compose_title()`). Posts, search results, archives and the not-found page take the same form, with a long page part cut at a word and an ellipsis. With Rank Math active, setup writes the whole tag into Rank Math's title field. On existing sites setup replaces a stored title tag only when it is one the theme wrote as that page's default earlier (`inc/data/title-history.json`, new, keyed by page and language), empty or too long; an editor's title is kept. The Search appearance box counts the page part against 43, with `[lq_ramadan]` counted as its four-digit year; the Search tab shows each whole title against 59. The title tag the theme prints is now escaped. Shortcodes are expanded only in stored title tags (for `[lq_ramadan]`), never in post titles or search terms, so a visitor's search cannot run a shortcode in the page title.
- Registry check (`bin/check-content.py`, Content workflow): `inc/data/pages.json` must give every page both language roles with all their fields, unique slugs without a, an or the, title-tag page parts of 43 characters at most and meta descriptions of 130 at most. A malformed registry, which would break setup, menus and the settings screens, now fails before it is merged.
- Images from Pixabay and Pexels (`inc/images.php`, `bin/fetch-commons-images.py`): beside Wikimedia Commons, the theme accepts Pixabay photos under the Pixabay Content License and Pexels photos under the Pexels License, each only from its own site (`lq_image_sources()`). The credit line names the source (Wikimedia Commons, Pixabay or Pexels) and links the image's page there and its licence terms. The fetch script reads a stock photo through the site's API with a key from the environment (`PIXABAY_API_KEY`, `PEXELS_API_KEY`); keys are never stored in the repository. The images workflow reads them from repository secrets and passes them only to a run started by hand (Actions > Images > Run workflow), never to a run triggered by a pull request, which runs the pull request's own code and could send the keys elsewhere.
- Four new images, each checked at full size and against the images of the sister themes available (no reuse): The Islamic Dilemma and the Qurʾān as Guardian, which had none, gains an old handwritten Arabic book (Pexels, lead image and featured image) and a Muṣḥaf on a carved rehal (Pexels); Start Here gains reading stands by a mosque window (Pixabay); FAQ gains the Earth at night (Pixabay) beside its question on countries and time zones. Captions and alt text in English and Malay.
- SSOT.md and `docs/seo.md` record the title rule and the image sources.

## 1.9.17 (2026-10-29)

- Seed data is JSON throughout. The page registry moves out of `lq_page_definitions()` in `inc/helpers.php` into `inc/data/pages.json`, read with `json_decode()` and never executed. The decoded registry is identical to the old array, so nothing on a live site changes.
- Setup does not run while `inc/data/pages.json` cannot be read: an empty registry would make every guide page look retired, and setup would trash them. The automatic run waits for the next visit, and a run from the Tools tab reports the error, as a warning in place of the "Setup finished" notice, and changes nothing.

## 1.9.16 (2026-10-29)

- Addresses without "a", "an" or "the" (`inc/slugs.php`, new): when WordPress builds an address from a title, on a post's or page's first publish, the words a, an and the are left out ("The Night of Decree" becomes `night-of-decree`). Other small words (is, of, and, dan) stay. A slug an editor types, the slugs setup gives the guide pages and every existing address are left as they are, so no address changes and no redirect is needed. If a title has nothing but those words, its address keeps them. The words come from the filter `lq_slug_stopwords`. Rule recorded in SSOT.md.
- None of the 30 guide-page addresses contained a, an or the, so none changed.
- Seed files: all 24 article seeds were already `content/<lang>/<key>.json` and all pass `lq_article_data()`. `bin/check-content.py` (new) applies the same rules (only `<lang>/<key>.json` files, valid JSON of the expected shape, every footnote marker matched to its note), and the Content workflow (`.github/workflows/content.yml`, new) runs it on pull requests that touch `content/`, so a seed setup would skip fails before it is merged. Documented in `docs/content.md`, which also gives the current seed-history command.
- SSOT.md: the seed-history row describes `bin/build-seed-history.php` as it now works (it adds to the file and never drops a hash); the page registry no longer mentions Malay pages awaiting translation.

## 1.9.15 (2026-10-29)

- The Islamic Dilemma and the Qurʾān as Guardian (`dilemma`, English) names the two parts of the argument "the first claim" and "the second claim", the term the sister sites use. The 1.9.14 text is already in `inc/data/seed-history.json`, so an unedited page takes the new wording on this version change.
- `FARUQI.md` sets out the Faruqian core, al-tawḥīd as al-Fārūqī set it out in *Al Tawhid: Its Implications for Thought and Life*, which every site in the network rests on. `CLAUDE.md` points contributors to it first.

## 1.9.14 (2026-10-29)

Code review fixes; no content changes.

- Setup lock (`inc/setup.php`): the lock is now a single `INSERT IGNORE` into the options table, as WordPress's upgrader lock is. The transient lock read and then wrote, so two admin requests arriving together could both run setup. A lock older than five minutes is taken over.
- Word counts on the Tools tab (`lq_word_count()`): counted with Unicode word matching. `str_word_count()` knows only unaccented ASCII letters and split words such as "Ṣaḥīḥ" and "ʿĀʾishah" into fragments.
- Language detection on a site in a subdirectory (`lq_current_role()`): the base path is removed only at a path boundary, so `/blog` no longer matches `/blogger/...`.
- Calendar export (`js/night-window.js`): lines longer than 75 octets are folded as RFC 5545 requires, counting UTF-8 octets and never splitting a character.
- Login screen (`inc/login.php`): accent colours are validated with `sanitize_hex_color()` and fall back to the defaults, as on the front end; the scheme class is passed through `sanitize_html_class()`.
- Breadcrumbs (`inc/schema.php`): a term link that comes back as `WP_Error` is no longer placed in the trail. `lq_page_key_for_id()` now calls `lq_page_key_of()` instead of duplicating it; an always-true check is gone.
- Draft links (`inc/draft-links.php`): the fragment is cut with `explode()`; `strtok()` skipped a leading "#" and read an in-page anchor as an address.
- Parent theme (`inc/parent.php`): `glob()` returning false no longer reaches `foreach`.
- Tools tab (`inc/settings.php`): "Replace with the shipped version" stops with a message when the page is not a guide page, instead of reporting an empty setup run; the Run setup help no longer says Malay pages await translation; translator comments sit before each string they describe.
- Search appearance box (`js/meta-box.js`): the live count keeps the translated wording ("12 of 60 characters") instead of replacing it with "12 / 60".
- `bin/build-seed-history.php`: keeps the hashes already in `inc/data/seed-history.json` and adds the new ones, so a version that left the git history is never dropped; with no argument it uses the theme's own folder. The usage line says to write to a new file, since redirecting onto the file truncates it before it is read.
- `bin/fetch-commons-images.py`: a 400, 404 or 410 is not retried (eight retries with growing waits held a permanent error for about nine minutes); the User-Agent carries the theme version from `style.css`; files are opened with `with`.
- Images workflow: skipped for pull requests from forks, which it can neither check out nor push to.
- Docblocks and alignment: `lq_menu_items()` documents `$upcoming`; the hreflang, block registration, editor script and content-filter comments describe what the code does; aligned assignments in the settings defaults, image data, SEO plugin map and guide menu.

## 1.9.13 (2026-10-29)

- Malay pages: 43 Arabic passages, Qurʾānic text among them, restored to the exact code points of the source text used on the English pages. The Malay build had applied Unicode NFC normalisation, which reorders shadda and vowel marks, merges alif with combining madda into U+0622 and turned non-breaking spaces before verse numbers into ordinary spaces. The text looked the same but no longer matched the KFGQPC orthography its notes cite.
- Prayer and Worship: the Arabic of ʿĀʾishah's report on the eleven units (al-Bukhārī 1147) now runs to "then he would pray three", matching the translation beneath it (English and Malay).
- Signs and Start Here: the summaries no longer say that most signs appear after the night; the clearest sign, the sun, is seen the next morning, while the moon and the rain were recognised during the night or at its end.
- Hadith and Sources: table captions give both verification dates, 26 and 28 October 2026.
- `inc/data/seed-history.json`: hashes of the 1.9.12 articles added.

## 1.9.12 (2026-10-29)

- Article length: every article is now between 1,600 and 2,500 words of body text in English and in Malay (footnotes not counted). The Night Planner and Hadith and Sources are exempt; What Is and Prayer and Worship stay at their current length. Rule recorded in SSOT.md.
- New material, all read on shamela.ws (English and Malay):
  - Start Here: "The night at a glance" (table), "Preparing before the last ten" (table), "If you cannot keep every night" (al-Bukhārī 2996), and four questions: why the date is unknown (al-Bukhārī 2023), whether Arabic is needed, the 15th of Shaʿbān, and starting late (al-Bukhārī 2015).
  - The Last Ten Nights: "All of the night, or most of it?" and "Waking the household" (Ibn Rajab; al-Tirmidhī 795 and al-Bukhārī 1127, both verified); Ibn Rajab on forgiveness at the end of the month, with the Musnad report given as his citation only.
  - Duʿāʾ: "Pardon and the forgiveness of sins" (Ibn Rajab on minor and major sins, Ibn al-Mundhir, repentance; his reflection on Sūrat Yūsuf 12:88 and 12:92).
  - Signs: Ibn Rajab's two statements on the calm of the night (Ubayy without a chain; Anas with a chain he calls weak), and a table row for the stars-and-dogs report. Hadith and Sources updated to match.
  - When: Ibn Kathīr on whether the night is fixed or moves.
- `inc/data/seed-history.json`: hashes of the 1.9.11 articles added.

## 1.9.11 (2026-10-28)

- Every shamela.ws link with an Arabic page title is followed by a translation of that title in parentheses: English on English pages, Malay on Malay pages (volume, page, book and edition, chapter). 288 links across all articles; the rule is recorded in SSOT.md.
- New material from Ibn Kathīr's *Tafsīr al-Qurʾān al-ʿAẓīm* (ed. al-Salāmah, vol. 8, pp. 441–450), read on shamela.ws (English and Malay):
  - Surah al-Qadr, verse 3: what "better than a thousand months" measures (Mujāhid, Qatādah, al-Shāfiʿī; Ibn Jarīr's choice, which Ibn Kathīr calls correct); the story of the Israelite warrior, given as Mujāhid's unattributed report; the report that the thousand months are the Umayyad reign (al-Tirmidhī 3350, verified on shamela.ws), with al-Tirmidhī's, al-Albānī's, al-Mizzī's and Ibn Kathīr's judgements.
  - Surah al-Qadr, verse 4: Ibn Kathīr's two explanations of the Spirit (Jibrīl, or a distinct kind of angel), replacing the statement that no other reading was needed.
  - Surah al-Qadr, new question: the word "hiya" as the 27th word.
  - What Is, new question: whether earlier communities had the night (Ibn Kathīr's two views).
  - What Is: the four Ibn Kathīr notes that cited the abridged English edition now also link the Arabic pages.
  - Hadith and Sources: held-back reports traced through Ibn Kathīr (angels outnumbering the pebbles; the mild night and weak sun; no star thrown), each still marked as not yet verified in its collection; the Umayyad report added as weak; Ibn Kathīr added to "Commentaries consulted".
  - Signs: the mild-night sign traced to its reports, still unverified.
- `inc/data/seed-history.json`: hashes of the 1.9.10 articles added.

## 1.9.10 (2026-10-28)

- Hadith and Sources (English and Malay): the hadith tables now cover every report in the Laylat al-Qadr chapters of Ṣaḥīḥ al-Bukhārī (nos. 2014–2024) and Ṣaḥīḥ Muslim (nos. 1165–1170). Six rows were added, each with a footnote linking the shamela.ws page where it was checked and the sunnah.com entry: al-Bukhārī 2018 (Abū Saʿīd: the move to the last ten and the rain on the 21st night), 2019 (ʿĀʾishah: “Seek it”, the shortened chain of no. 2017) and 2022 (Ibn ʿAbbās: “when nine have passed or seven remain”, with his “seek it on the twenty-fourth”); Muslim 1165 (Ibn ʿUmar: the Companions' dreams agreeing on the last seven), 1167 (Abū Saʿīd, as al-Bukhārī 2018) and 1169 (ʿĀʾishah: seek it in the last ten).
- `inc/data/seed-history.json`: hashes of the 1.9.9 articles added.

## 1.9.9 (2026-10-28)

- Citations: all 52 hadith numbers the guide cites (al-Bukhari, Muslim, al-Tirmidhi, Abu Dawud, Ibn Majah, al-Nasa'i) were located on shamela.ws at the cited number and the key wording checked. Footnotes that cited only sunnah.com now also link the shamela.ws page. Link text is the linked page's title instead of a bare address (shamela.ws: the Arabic page title; sunnah.com: collection and number; Quran.com API and Britannica named). English and Malay.
- New material from three commentaries read on shamela.ws (English and Malay):
  - When Is Laylat al-Qadr?: "What the scholars concluded about the date": Ibn Hajar's survey of more than forty positions, five of them in a table, and his conclusion (an odd night of the last ten that moves; the 21st or 23rd for the Shafi'is, the 27th for the majority); al-Nawawi on the agreement that the night continues, and al-Qadi 'Iyad on what "taken up" means; Zayd ibn Thabit and the 17th night, with Ahmad's remark, from Ibn Rajab.
  - Prayer and Worship: "How the early generations kept these nights" from Ibn Rajab (bathing, perfume and best clothes on the hoped-for nights; Sufyan al-Thawri on supplication; Sa'id ibn al-Musayyib and al-Shafi'i on 'Isha' and Fajr in congregation; striving by day as well).
  - Signs: al-Qadi 'Iyad's two explanations of the sun without rays; "Signs, wonders and steadfastness" (Ibn Hajar, al-Tabari, Ibn al-Munayyir). The sea-water report is traced (Ibn Rajab, through Abu al-Shaykh): an observation of the 17th night by a servant of 'Uthman ibn Abi al-'As, not a saying of the Prophet.
  - Du'a: Ibn Rajab on why pardon is asked for at the end of the effort.
  - Hadith and Sources: "Commentaries consulted"; the sea-water row updated.
- Correction: pages that said recognising the night is no condition of its reward (FAQ, What Is, Signs, Prayer and Worship, Sources) now give both scholarly views as Ibn Hajar records them: al-Tabari and others held that the reward is gained without anything being made known; most scholars, reading Muslim's "and he coincides with it", held that the promised reward is for one to whom the night is made known, without denying reward to every sincere seeker.
- "Tightening the waist-wrapper" (What Is, Last Ten Nights) now gives both explanations, with Ibn Rajab's preference for withdrawing from his wives.
- What Is: Malik's report without a chain (balagh) on the shorter lives of this community, via Ibn Rajab.
- Malay Night Planner: the two Commons photos, as on the English page.
- `inc/data/seed-history.json`: hashes of the 1.9.8 and link-title versions added, so unedited pages take the new text.

## 1.9.8 (2026-10-28)

- Malay translations of all eleven articles in `content/ms/`: Mula di Sini, Apa Itu Lailatulqadar?, Surah al-Qadr, Bilakah Lailatulqadar?, Sepuluh Malam Terakhir Ramadan, Tanda-Tanda Lailatulqadar, Amalan Malam Lailatulqadar, Doa Lailatulqadar, Soalan Lazim, Hadis dan Sumber Rujukan, and Dilema Islam dan al-Quran sebagai Pengawas (until now a Malay draft). With the existing Perancang Malam, every Malay guide page now ships an article, so setup seeds and publishes them all beneath /ms/ on the next admin visit and the Malay reading path has no "Akan datang" entries left. Each article keeps the block structure, Arabic text, footnotes, internal `{{url:key}}` links and `[lq_ramadan]` shortcodes of its English original; footnote IDs are new. Spelling and grammar follow Pedoman Umum Ejaan Bahasa Melayu and Tatabahasa Dewan (rules recorded in SSOT.md, Editorial decisions). Links to sister sites, which are in English, are marked as such.
- Commons images on Malay pages: `inc/data/images.json` and `bin/commons-images.json` carry `alt_ms` and `caption_ms`, which `lq_image_figure()` uses on Malay pages (falling back to English); the credit label reads "Imej". `bin/fetch-commons-images.py` passes the two fields through. The image credits list on Hadis dan Sumber Rujukan uses Malay page titles and alt text.
- `inc/data/contextual-links-ms.json`: "dilema Islam" links to the Malay Islamic dilemma page.

## 1.9.7 (2026-10-28)

- Upgrade fix (`inc/setup.php`): pages seeded by 1.9.0, before `_lq_seed_hash` existed, were reported as "Edited, not updated" although nobody had changed them, so they stayed drafts ("Coming soon" in the reading path) and never took newer content. When 1.9.0 seeded a page, links to guide pages that were still drafts were written as WordPress's draft address, `/?page_id=N`, which the comparison with `inc/data/seed-history.json` did not recognise. `lq_article_link_urls()` now also returns that address, so `lq_unresolve_article_links()` turns it back into `{{url:key}}` and those pages match their shipped version. Seen on a 1.9.0 site upgraded to 1.9.6: The Last Ten Nights of Ramadan, Signs of Laylat al-Qadr and Laylat al-Qadr Duʿāʾ. Setup reruns on the version change, so affected sites are corrected on the next admin visit.

## 1.9.6 (2026-10-26)

- New shortcode `[lq_lanah]` (`inc/helpers.php`): لعنة الله, laʿnat Allāh, "the curse of God", set after the name of Paul of Tarsus as calligraphy. `.lq-lanah` (`css/front.css`) draws `images/lanat-allah.svg` (copied from injil.help) as a mask in the `accent-1` preset, so it follows the night and dawn schemes and the accent colours in the settings; the palette has no red. In forced-colours mode it is drawn in `CanvasText`. The words "laʿnat Allāh, the curse of God" stay inside, visually hidden, for screen readers, search and a copy and paste, and show as written where the browser cannot draw a mask. The contextual-link engine skips `.lq-lanah`.
- Prose revised to the house style (The Islamic Dilemma and the Qurʾān as Guardian, English).
- No placement. The site's only mentions of Paul are two passing links to Apostle of Doom in The Islamic Dilemma and the Qurʾān as Guardian (`dilemma`), which does not discuss him. No content changed, so `inc/data/seed-history.json` is unchanged. Policy for the owner: by hand and rare, never in titles, headings, excerpts, descriptions, menus, alt text, structured data or quotations.
- Font licence: the calligraphy is drawn from the outlines of Dubidam Arabic (NamelaType), whose metadata names a free personal-use licence. A web licence is the site owner's to hold.

## 1.9.5 (2026-10-26)

- Signs of Laylat al-Qadr: the FAQ on watching the sunrise no longer suggests looking at the sun; it now says never to look directly at the sun.
- Gradings: the Duʿāʾ page (footnotes and table) and Last Ten Nights now give al-Albānī's grading first, beside Dār al-Salām's, as the other pages do. The Duʿāʾ page keeps both wordings of al-Tirmidhī 3513 (sunnah.com, Darussalam, includes *karīm*; the Shākir edition omits it).
- Front pages (English and Malay): verse 97:3 is now quran.com `text_qpc_hafs` exactly (shadda before kasra, no-break space before the verse number).
- When Is and Last Ten Nights: the fixed Gregorian date for Ramadan 1448 is removed from the calendar footnote, following the SSOT date rule.
- `inc/data/seed-history.json` regenerated, so unedited pages take the corrected content.
- New English article, The Islamic Dilemma and the Qurʾān as Guardian (`dilemma`, /islamic-dilemma/; Malay slug `dilema-islam`, a draft until translated), in the reading path and footer. It answers the "Islamic dilemma" from the verses on the Qurʾān sent down on the Night of Decree as confirming (2:97, 3:3, 46:12) and guardian (5:48), with 5:46 to 5:47, 5:68, 10:94 and 2:79. Qurʾānic text is quran.com `text_qpc_hafs`, verbatim. Ibn Kathīr on 5:47 and 5:48, al-Bukhārī 7362 and 7363 and the chapter heading on taḥrīf are VERIFIED on shamela.ws (26 October 2026); the parallel in Abū Dāwūd 3644 is noted with al-Albānī's grading, ḍaʿīf. It carries the network block "The Islamic dilemma across the network" linking the six sister pieces. Focus keyword "islamic dilemma"; setup seeds and publishes it like the other shipped articles.

## 1.9.4 (2026-10-26)

- Content publishes itself. Setup runs on the first admin visit (manage_options) after the theme is activated and again after every update (when `LQ_VERSION` differs from `lailatulqadar_setup_version`), under a lock (transient `lailatulqadar_setup_lock`) so two requests never run it at once; a front-end request never writes. Every page whose article ships in `content/<lang>/<key>.json` is filled and published; About, Contact and Malay pages without a translation stay drafts, so nothing empty goes live.
- Content refresh. Setup stores `_lq_seed_hash` (md5 of the content as written plus md5 of its footnotes) on each page it fills. When a shipped article changes, a page that still matches its hash takes the new version through `wp_update_post()`, which keeps a revision, and keeps its status. A page an editor has changed is never overwritten: it is marked `_lq_seed_edited` and listed on the Tools tab under "Edited, not updated", with a button (nonce, manage_options, confirmation) to replace it. Pages seeded before the hash existed count as unedited when they match any earlier shipped version, recorded as md5s in `inc/data/seed-history.json` (built from the git history of `content/`).
- Obsolete copies go to the trash, never deleted outright: pages carrying the theme's `_lq_lang` marker that the registry no longer points to (empty drafts from earlier setups, a page renamed to `slug-2`), when they hold no text or only text the theme wrote. Edited copies are kept and reported; pages the theme did not create are never touched. Setup now also records each page's key (`_lq_key`). The setup report lists pages filled, published, updated, left as edited, trashed and kept.
- Five new English articles, seeded into empty drafts by Run setup: Start Here (`start`), What Is Laylat al-Qadr? (`what`), Prayer and Worship on Laylat al-Qadr (`worship`), Frequently Asked Questions (`faq`) and Hadith and Sources (`sources`). Qurʾānic text is quran.com `text_qpc_hafs`, inserted verbatim. Every hadith cited is VERIFIED on sunnah.com and shamela.ws (26 October 2026), with gradings from al-Albānī and Dār al-Salām; where gradings differ, al-Albānī's takes precedence, so Ibn Mājah 1644 is listed as ḥasan ṣaḥīḥ, with Dār al-Salām's ḍaʿīf shown beside it. Written with the sister sites' content in mind: consistent hadith numbers, and links out where a sister site goes deeper.
- Links to guide pages that are not yet published show as plain text to visitors (`inc/draft-links.php`), so publishing one article before the pages it links to never leads a reader to a page not found. Editors still see the links.
- Images from Wikimedia Commons on the eleven English articles: 20 freely licensed photographs and manuscript pages (public domain, CC0, CC BY, CC BY-SA) chosen and checked, one to two per article, each with its caption and a credit naming the author, the licence (linked to its deed) and the Commons file page. They are WebP at 640 and 1200 pixels in `images/commons/`, each under 200 KB, with `width`, `height`, `srcset` and `sizes`; the lead image loads first and the rest lazily. Credits are data in `inc/data/images.json`, read with `json_decode()` (`inc/images.php`). Articles place them with the new Commons image block (`lailatulqadar/photo`); the Sources page lists every image under "Image credits" (`lailatulqadar/image-credits`). No image repeats one used by a sister theme. Four are bundled so far (Start Here, What Is Laylat al-Qadr? and the Sūrat al-Qadr lead); upload.wikimedia.org refused further downloads from the build machine (HTTP 429), so the Images workflow (`.github/workflows/images.yml`) fetches the other sixteen. Until a file is present its block renders nothing.
- `bin/fetch-commons-images.py` (with `bin/commons-images.json`) checks each file's licence and status through the Commons API, with a descriptive User-Agent and back-off on rate limits, and writes the images and their credits.
- Setup sets each page's lead image as its featured image, copying it once into the media library with its credit as the caption. A featured image an editor has chosen is never replaced, and one removed is not put back. Switch: Theme Options > Images.
- Rounded, pill design: radius tokens in `theme.json` (`settings.custom.radius`: small, medium, large, pill) used in every stylesheet. Cards, figures, images, the In brief box, tables, verse and hadith cards, the footnotes area and the night window have rounded corners; buttons, tags, categories, "Coming soon" badges, header menu items, breadcrumbs, pagination, the language switcher and credit links are pills.
- Mobile, tablet and desktop: fluid type in `theme.json`, phone (to 600px) and tablet (601 to 1024px) rules in `css/front.css`. On phones the header menu is a scrolling row of 44px pills, tables scroll inside their rounded frame, figures scale, Arabic wraps without overflow, and the night window's controls are at least 44px tall. No page scrolls sideways at 320px.
- The one-night bar in Sūrat al-Qadr and the night marker in the What Is Laylat al-Qadr? month grid are labelled as enlarged, not to scale.
- Sūrat al-Qadr: a thousand lunar months is about 29,530 nights, not 30,400.
- When Is Laylat al-Qadr?: al-Bukhārī 2023 is glossed literally ("the ninth, the seventh, the fifth").

## 1.9.3 (2026-10-26)

- The shipped articles are JSON data files: `content/<lang>/<key>.json` holds the block markup under `content` and the core footnotes under `footnotes`, in place of `<key>.html` and `<key>.footnotes.json` (both removed). For security, setup reads them with `json_decode()` through `lq_article_data()`, which accepts only a lower-case language and key, refuses a file of any other shape whole, and never includes or executes it. The seeded text is byte-identical; footnotes carry the same entries.

## 1.9.2 (2026-10-26)

- The settings screen is called Theme Options (Appearance > Theme Options), as in the other themes of the network; its address (`themes.php?page=lailatulqadar`) and its tabs are unchanged.
- The Qurʾān face is served as `fonts/kfgqpc/kfgqpc-hafs-uthmanic.woff2` (107 KB) in place of the original TTF (298 KB, removed): `theme.json`, the verse-page preload (`type="font/woff2"`) and the settings preview all point at it. The owner chose on 2026-10-26 to serve a WOFF2 conversion of the KFGQPC HAFS Uthmanic Script (107 KB, from 298 KB), accepting that the KFGQPC licence forbids modifying the font. The conversion is lossless for glyphs, cmap and OpenType layout; the digital signature (DSIG) is dropped. Recorded in SSOT.md.
- Contextual links run on guide pages and blog posts, and the docs now say so; another post type (an event, a product) receives none. Only the post being viewed is linked, never one rendered beside it.
- A list item holding several paragraphs receives at most one new link, like a paragraph; before, each inner paragraph reset the count.
- A match the contextual links pass over (its page already linked, this page, a full limit, a used paragraph) no longer hides a phrase that overlaps it: "Paul of Tarsus" in "Peter and Paul of Tarsus" now links after "Peter and Paul" has been linked, because the search resumes one character after a passed-over match. A phrase wholly inside it ("Barnabas" in "Gospel of Barnabas") still stays unlinked. Output on the guide content is unchanged.
- A negative cap on the Contextual links tab saves as 0; before, `absint()` turned -4 into 4.
- A paragraph holding one invalid UTF-8 byte (a bad import or paste) keeps its text; before, the contextual links emptied it, because a `/u` pattern returns nothing on invalid UTF-8. The run is left as it is and the rest of the page is still linked.
- The phrase pattern can no longer blank the page. It is checked as it is built; once it outgrows PCRE's size limit (about 600 extra phrases on top of the shared map), the phrases are split into patterns that compile, searched together so the first and longest mention still wins (`lq_ctx_patterns()`, `lq_ctx_replace()`). Before, a pattern too large to compile emptied every paragraph on every page.
- Without mbstring, a phrase written in non-ASCII capitals ("SŪRAT AL-QADR") links; before, its lookup missed because `strtolower()` lowers ASCII only.
- Extra phrases and excluded slugs are split byte-wise, so a stray invalid byte drops one line instead of every line, and no longer stops the page with a TypeError.
- An element left unclosed inside a region where no link may go (a `<code>` or `<q>` without its end tag inside a list item or paragraph) ends with its parent; before, it switched contextual links off for the rest of the page. Every open element is now tracked, so closing one closes any left open inside it.
- `languages/lailatulqadar.pot` and `languages/ms_MY.po` list the strings of the Contextual links tab, which were missing; the tab's help text now names blog posts and list items.
- Extra phrases, Malay extra phrases and excluded slugs keep percent-encoded characters when saved (`lq_sanitize_ctx_textarea()`); before, `sanitize_textarea_field()` stripped them, so an encoded sister address such as `https://bestofislam.org/glossary/%D8%B5…/` was saved as `/glossary//` and linked to the wrong page.

## 1.9.1 (2026-10-26)

Contextual links in the running text, to the guide pages here and to inner pages on the six sister sites.

### Added
- `inc/contextual-links.php`: as a guide page renders, the first mention of a known phrase in its running text links to the page that treats it. Each address is linked once a page; no paragraph or list item receives more than one new link; the current page is never linked; headings, links, quotations, figures and captions, tables, footnotes, verses, hadith, Arabic, and the "In brief" box are skipped. The stored text is never changed.
- `inc/data/network-links.json`: the shared map of phrases and inner pages for all seven sites of the network (abrahamic-religions.com, bestofislam.org, injil.help, apostleofdoom.org, compelling-evidence.com, murtadd.org, lailatulqadar.guide). The same file ships in every theme. Entries for this site link to the published guide page, so a draft is never linked; entries for a sister site link to that site.
- `inc/data/contextual-links-ms.json`: Malay phrases for the Malay guide pages beneath /ms/. Malay pages link only to Malay pages on this site, since the sister sites are in English.
- Settings, Contextual links tab: links to this site on or off, links to sister sites on or off, a cap for each (default 4 and 3 a page), extra phrases for English and Malay pages ("phrase | address", read before the maps), and page slugs that never receive links. Filters `lq_contextual_links_map` and `lq_contextual_links_enabled`.
- Links carry the class `lq-ctx-link`; links to a sister site add `lq-ctx-link--sister` and `rel="noopener"`, and open in the same tab.

## 1.9.0 (2026-09-26)

The theme now runs both languages itself. Polylang is no longer needed or supported. See docs/languages.md.

### Added
- `inc/languages.php`: page language and translation pairing without a plugin. The Malay home is the page at /ms/ (template "Language home page", `templates/page-home.html`), and every Malay guide page sits beneath it, so its address begins with /ms/ through WordPress's own page hierarchy. Each page carries `_lq_lang` (en or ms) and `_lq_translation` (the paired page).
- On Malay pages: `<html lang="ms-MY">`, the site name "Lailatulqadar" (Languages tab), Malay wording on the search screen, and `?lang=ms` on search forms so results stay in Malay.
- hreflang links (en, ms-MY, x-default) on every page that has a published translation, and on the two home pages. Printed with or without an SEO plugin, since Rank Math does not produce them.
- Language switcher: links to the same page in the other language, or to that language's home when no translation is published.
- Helpers `lq_role_of()`, `lq_is_home()`, `lq_translation_of()`, `lq_hreflang()`.

### Changed
- Run setup always creates both languages, places the Malay pages beneath the Malay home, gives the Malay home the address /ms/, and pairs every page with its translation. Pages adopted from a Polylang install keep their content and move under the Malay home.
- Languages tab explains the arrangement and shows the Malay home address; Polylang language-code fields removed.
- Internal links in seeded articles resolve to the real page addresses.

### Removed
- Every Polylang call and requirement. A notice asks for Polylang to be deactivated if it is still active.

## 1.8.1 (2026-09-26)

### Added
- Reading path on the front page: guide pages not yet published appear in their place as plain text with a "Coming soon" ("Akan datang") label, so the full plan shows from launch. Header, footer and HTML sitemap still list published pages only. Filter `lq_path_show_upcoming` turns this off.
- Tools tab, "Guide pages": every guide page in both languages with its word count and state (published; draft ready to publish; draft not written; published with little or no text; not created), linked to the editor. Buttons to publish every written draft at once and to return published pages with little or no text to draft. A note when WordPress's "Sample Page" is still published, and a warning when Polylang is not ready.
- `lq_page_status_report()` and `lq_word_count()` helpers.

## 1.8.0 (2026-09-25)

Checked against Twenty Twenty-Five 1.5, supplied by the site owner. See docs/parent-theme.md.

### Added
- `templates/home.html` and `templates/page-no-title.html`. The parent's versions had still applied to the posts index and to pages using the "Page without title" template.
- Heading on the posts index (`patterns/blog-title.php`): the posts page's title, or "Posts" / "Catatan".
- `inc/parent.php`: the parent stylesheet now carries the parent's version number; the parent's style variations, colour palettes and typography presets are held back from the Site Editor (filter `lq_allow_parent_variations` restores them). The parent's block and section styles remain.
- `theme.json`: code blocks use the child's monospace stack at weight 400, replacing the parent's reference to Fira Code, which the child does not load; the "Page without title" template is named in the child.

### Changed
- `front.css` now loads after the parent stylesheet by declared dependency, so the child's rules always win on equal specificity.

### Checked
- Every parent style rule and template references only presets the child defines, apart from the two font references now overridden. No parent pattern references a parent font.

## 1.7.9 (2026-09-25)

### Changed
- Header: the logo lockup uses the lantern alone, beside the calligraphy. The full mark with the crescent and star remains on the login screen, the touch icon and the 512 px structured-data logo; the browser-tab icon keeps the lantern alone.

## 1.7.8 (2026-09-25)

### Changed
- Logo mark redrawn as a Ramadan lantern: an onion dome with petal lines and a hanging ring, a collar, a glass body with an arched window lit by a flame, and a stepped base, set against a crescent with a four-pointed star. Proportions, dome and window drawn after the reference icon supplied by the site owner; the artwork is original.
- `lq_mark_svg( 'icon' )` gives the lantern alone for very small sizes. The browser-tab icon (SVG and 32 px) uses it; the touch icon, the 512 px structured-data logo, the header and the login screen use the full mark.
- The mark is larger in the header (2.6rem) and on the login screen (88 px) to show the detail.

## 1.7.7 (2026-09-25)

### Added
- Templates `single.html`, `archive.html`, `search.html` and `index.html`, so every view carries the theme's design where the parent theme's templates had applied before (a narrow left-set post column with an open comment form, and archives and search results printing whole articles).
  - Single post: breadcrumbs, category eyebrow, title, date, featured image, content and previous/next links; no comment form.
  - Archive, blog index and search: breadcrumbs, title, search box (search only), and the entries as cards with date, linked title and a 32-word excerpt; numbered pagination; a bilingual "nothing matched" message with the reading path (`patterns/no-results.php`).
- Breadcrumbs extended to posts (Home, category, post), archives, the blog index and search results; structured data now covers single posts as Article.
- Guide pages without a written excerpt use their meta description as the excerpt in lists and search results.

## 1.7.6 (2026-09-25)

### Changed
- Logo: the rising-sun mark is replaced by a hanging mosque lamp (qandīl) with its flame, paired with the Arabic calligraphy of ليلة القدر. Header lockup: lamp, calligraphy, a thin rule, then the site title. Login screen: lamp, calligraphy, site name, tagline. Both follow the night and dawn schemes.
- Favicon, touch icon and the 512-pixel structured-data logo redrawn with the lamp on an indigo tile.

### Added
- General tab, "Logo calligraphy": choose a transparent PNG (or SVG, where the site allows SVG uploads) from the Media Library; the theme recolours it to the scheme's gold with a CSS mask, so one file serves both schemes. With no image chosen, the words are typeset in Arslan Wessam B.
- `lq_calligraphy_html()` helper; `lq_mark_svg()` now returns the lamp.

## 1.7.5 (2026-09-25)

### Added
- Login screen (`inc/login.php`, `css/login.css`) styled to the theme on every wp-login.php screen: log in, lost password, reset password, registration and the interim login.
  - Brand block above the form: the logo mark, the site name in EB Garamond, a tagline and an optional note, in the language the visitor logs in with (English or Malay).
  - Night sky with a faint star field and a rayless sun rising at the foot of the page, echoing the mark; the dawn scheme uses the light palette, and "auto" follows the device.
  - Card with a gold top rule, cream inputs with a gold focus ring, a full-width gold button, and restyled messages, links, privacy link and language switcher.
  - Accent colours from the Colours tab; favicon as on the site; browser title "Log In ‹ Laylat al-Qadr" (WordPress removed from the title).
- Login settings tab: tagline and note in English and Malay, with a preview link.
- `lq_mark_svg()` helper: one source for the logo mark, used by the header block and the login screen.

## 1.7.4 (2026-09-25)

Rank Math is the site's SEO plugin; the theme now gives way to it on everything it controls. Tested against Rank Math 1.0.279 with the plugin on and off. See docs/rank-math.md.

### Added
- Rank Math variables `%lq_ramadan_year%` and `%lq_ramadan_hijri%`, registered through Rank Math's own variable system, so dated titles and descriptions roll over inside Rank Math and show correctly in its snippet preview.
- Breadcrumbs block: shows Rank Math's trail (and leaves BreadcrumbList to Rank Math) when Rank Math breadcrumbs are on; styled to match the theme.

### Changed
- Run setup writes Rank Math fields only when they are empty or still hold a default from an earlier theme release; dated defaults are written with `%lq_ramadan_year%`. Fields edited in Rank Math are never overwritten. Fixed-year "2027" values written by earlier releases are converted.
- Verification codes: the theme prints none while an SEO plugin is active; the Search tab points to Rank Math's Webmaster Tools settings instead of showing the fields.
- General tab: the author fields state that the SEO plugin supplies structured data while it is active.

### Already in place (confirmed)
- Title tags, meta descriptions, structured data, the XML sitemap and the editor's Search appearance box were already handed to the SEO plugin; testing showed one title, one description, one canonical and a single JSON-LD graph (Rank Math's) on every page.

## 1.7.3 (2026-09-25)

Second pass against Google's SEO Starter Guide and supported structured data list.

### Added
- Profile page structured data on the About page in both languages (`WebPage` + `ProfilePage`, with `mainEntity`, `dateCreated`, `dateModified`): the author named on the General tab, or the organisation when none is named.
- Search tab: Google Search Console and Bing Webmaster Tools verification codes. Accepts the code or the whole meta tag; printed on the front page only.

### Changed
- Last Ten Nights article: the "Read more" column became "Where this guide covers it", and its unlinked "Seeking forgiveness" entry now links to the duʿāʾ page.

## 1.7.2 (2026-09-25)

### Added
- Logo mark (`lailatulqadar/logo-mark`) beside the site title in the header: a sun at the horizon without rays, the sign of the morning after Laylat al-Qadr (Muslim 762a), beneath a four-pointed star for the night itself. Drawn in the scheme's colours, so it follows night and dawn. Decorative for assistive technology; the site title carries the name and link.
- `images/`: `lailatulqadar-mark.svg` (favicon on an indigo tile), `favicon-32.png`, `apple-touch-icon.png` (180 × 180) and `lailatulqadar-mark-512.png`. They serve as favicon, touch icon and Organization logo until a Site Icon is set in Settings > General, which then takes over.

### Changed
- Header items align on their centres, so the mark, title, menu and switches sit on one line.

## 1.7.1 (2026-09-25)

### Added
- Light and dark switch (`lailatulqadar/scheme-toggle`) in the header, after the language switcher. It shows a sun in the night scheme and a moon in the dawn scheme, labels itself in English or Malay ("Switch to light mode", "Tukar ke mod cerah"), and remembers the visitor's choice in their browser (`localStorage` key `lq-scheme`). The site-wide scheme remains what first-time visitors see.
- `js/scheme.js`, loaded in the head so a saved choice applies before the page paints.
- Colours tab: option to show or hide the switch.

### Fixed
- Night window in the dawn scheme: the bar now darkens towards the middle of the night (warm sand at sunset and dawn, deep indigo at midnight) where it had faded to white. The "now" marker gained a halo so it stays visible on light and dark parts of the bar in both schemes.

## 1.7.0 (2026-09-25)

Audited against Google's SEO Starter Guide and Google's list of supported structured data (updated 15 June 2026), both supplied by the site owner. See docs/google-guidelines.md.

### Added
- JSON-LD graph on every page (`inc/schema.php`): Organization (logo from the Site Icon), WebSite, WebPage, BreadcrumbList, and Article on the ten guide articles (headline, description, dates, author, publisher, language, featured image when set). Language-aware (`en`, `ms-MY`). Filter `lq_schema_graph`. Printed only when no SEO plugin is active.
- Breadcrumbs block (`lailatulqadar/breadcrumbs`), placed above the title in the page template; Home or Utama, then the page.
- Author name and profile URL for structured data (General tab); empty means each page author's display name and the About page.

### Changed
- XML sitemap limited to pages: the user and taxonomy sitemaps, which would list empty archives, are removed (theme-only; SEO plugins keep control of their own sitemaps).
- Night Planner title tags and descriptions now describe the night window ("Laylat al-Qadr Night Planner: Last Third Times by City"); setup replaces the old checklist wording.

### Removed from the plan
- FAQPage schema: Google no longer lists it among supported rich results.

## 1.6.1 (2026-09-25)

### Added
- Hijri equivalents beside every Gregorian date the site generates:
  - `[lq_ramadan]` adds the Hijri date in brackets to `start`, `alt`, `eid` and `night` ("Friday 5 March 2027 (night of 27 Ramadan 1448 AH)"); `hijri="0"` suppresses it where the sentence already names the Hijri date. New `show="hijri_night"`.
  - Odd nights dates block: the first column names each night by its Hijri date ("Night of 27 Ramadan 1448 AH"), the column headings state which Gregorian date 1 Ramadan falls on, and the Eid row reads "1 Shawwal 1448 AH".
  - Night window: a Hijri line under each night's heading, Hijri dates in the status line and in the calendar entries, "1 Ramadan:" on the start-date choices, and Hijri dates in each night card's accessible label.
  - Ramadan Dates tab: each Gregorian date shown with its Hijri equivalent.
- Malay forms use "H" and Syawal ("malam 27 Ramadan 1448 H", "1 Syawal 1448 H"); English uses "AH" and Shawwal.
- `lq_hijri()` helper.

### Changed
- When Is Laylat al-Qadr? and The Last Ten Nights of Ramadan: headings read "Ramadan 1448 AH (2027)", and the text gives the Hijri date of the 27th night and of Eid.

## 1.6.0 (2026-09-25)

### Added
- Perpetual Ramadan calendar (`inc/ramadan.php`): 1 Ramadan and 1 Shawwal for 1446 to 1473 AH (2025 to 2051) under the Umm al-Qura calendar, generated from the Unicode CLDR "islamic-umalqura" calendar (ICU 78.2) and checked against published dates for 1446, 1447 and 1448. The site shows the Ramadan in progress, or the next one, and rolls over the day after Eid. Each year offers the following day as the alternative start for countries that rely on local sighting.
- Shortcode `[lq_ramadan]` (`show="year|hijri|start|alt|eid|night"`, `n`, `which`, `style`) for dates in text, headings, title tags and meta descriptions. Expanded for the theme's own tags and inside Rank Math and Yoast titles and descriptions.
- Odd nights dates block (`lailatulqadar/odd-nights`), with an optional expected Eid row, in English and Malay.
- Night window: year switcher from the previous Ramadan to ten years ahead; the start choice now means "Umm al-Qura date" or "one day later" in every year.
- Filter `lq_ramadan_today` for previewing another date.

### Changed
- Ramadan Dates tab: shows the next five years automatically; the date fields became an optional override for one year when an official announcement differs.
- When Is Laylat al-Qadr? and The Last Ten Nights of Ramadan use the shortcode and the new block in place of fixed 2027 text and tables. Their title tags and meta descriptions do the same; setup replaces the fixed-2027 versions from earlier releases.
- Night window label "Ramadan began on" became "Start of Ramadan", which reads correctly for future years.

## 1.5.2 (2026-09-25)

### Added
- Three cities in the night window, all in the Southeast Asia group: Marawi (Philippines; 8.0047, 124.2854; Asia/Manila; 20° / 18°), Narathiwat (Thailand; 6.4350, 101.8229; Asia/Bangkok; 20° / 18°) and Maungdaw (Myanmar; 20.8269, 92.3661; Asia/Yangon; Karachi). Coordinates from OpenStreetMap Nominatim. The presets now number 41.

## 1.5.1 (2026-09-25)

### Changed
- Night window on tablets (30rem to 56rem wide, which covers iPad mini, iPad and iPad Air in portrait and small Android tablets): all ten nights show at once in two rows of five, with no sideways scrolling. From 40rem to 56rem the city and start-date controls sit side by side, the location button spans the city column, and the two start dates share one line.
- Hover lift on night cards applies only to devices with a pointer that hovers, so touch screens do not show a stuck hover state.
- The "tonight" dot on a night card no longer changes the card's height.

### Fixed
- The "In brief" box, tables, figures and verse cards now align with the text column; their padding had pushed them wider than the column at every screen size.

## 1.5.0 (2026-09-25)

### Added
- Night window block (`lailatulqadar/night-window`): an interactive timetable of the last ten nights. For a chosen city it shows when each night begins (sunset), when its last third begins, and when dawn ends it, with a live status line ("Tonight is the 23rd night…", countdown to the last third), a visual bar of the night divided into thirds with a "now" marker, and stat cards.
- 38 preset cities across the Muslim world plus London and New York, grouped by region, each with its national or nearest standard calculation method; "Use my location" option calculated on the device.
- Choice of Ramadan start date (expected and alternative), remembered in the browser along with the city.
- Calendar export (.ics) for one night or all ten, each with a reminder fifteen minutes before the last third.
- English and Malay interfaces; the Malay page defaults to Kuala Lumpur, the English page to Makkah.
- Ramadan Dates settings tab (Hijri year, expected start, alternative start).
- Night Planner page content in English and Malay, seeded into empty drafts by Run setup, with the last-third hadith (al-Bukhārī 1145, VERIFIED).
- adhan 4.4.6 (MIT) bundled in `js/vendor/`.

## 1.4.0 (2026-09-25)

### Added
- First tranche of English articles in `content/en/`: Laylat al-Qadr Duʿāʾ (1,333 words), Sūrat al-Qadr (1,429), When Is Laylat al-Qadr? (1,317), The Last Ten Nights of Ramadan (1,268), Signs of Laylat al-Qadr (1,240). Each has an "In brief" box, tables, an inline SVG illustration, Qurʾānic text in KFGQPC Hafs from the verified Quran.com text, hadith Arabic from sunnah.com, and footnotes in the core Footnotes block.
- Run setup fills any empty draft with its shipped article and footnotes. Internal links written as `{{url:key}}` resolve to the page address in the same language. Pages stay drafts until published.
- Styles for the brief box, tables, figures, verse and hadith cards, and footnotes.

## 1.3.0 (2026-09-25)

### Changed
- Latin text now uses EB Garamond (SIL Open Font License), supplied by the site owner, in place of Literata. It covers the full transliteration set (ā, ī, ū, ḥ, ṣ, ṭ, ḍ, ẓ, ʿ, ʾ). Subset to Latin ranges, weights 400 to 700: about 90 KB per style. Body size raised slightly to suit the face.
- Non-Qurʾānic Arabic (hadith, supplications, quotations, Arabic terms) now uses Arslan Wessam A, supplied by the site owner, so it is visibly distinct from Qurʾānic text in KFGQPC Hafs. Noto Naskh Arabic stays only as a fallback for glyphs Arslan lacks and is not downloaded otherwise.
- Arslan faces use `size-adjust: 140%` so their small drawn size matches the Latin line.

### Added
- "Hadith or supplication" paragraph style (Arslan Wessam A, right-to-left).
- "Arabic quotation (display)" paragraph style (Arslan Wessam B, centred, pale gold).

### Removed
- Literata font files.

## 1.2.0 (2026-09-25)

Aligned with the SEO Work Progress template (the agency checklist) supplied on 25 September 2026.

### Added
- HTML sitemap page in both languages (`/sitemap/`, `/ms/peta-laman/`), published by setup, listed in the footer, and rendered by the guide menu block's new `sitemap` set.
- Rank Math support: on Run setup, empty Rank Math title, description and focus keyword fields are filled from the page registry. The registry now carries a focus keyword per page and language.

### Changed
- Title tag limit lowered from 65 to 60 characters to match the template. Five titles were shortened (front page, Signs, Duʿāʾ, Night Planner, Soalan Lazim).
- Setup now replaces any stored title tag or meta description that exceeds its limit with the registry value.

## 1.1.1 (2026-09-25)

### Changed
- Qurʾānic text renders in KFGQPC HAFS Uthmanic Script alone. The fallback faces were removed from its stack, the face uses `font-display: block` so no substitute font appears while it loads, and its rules now outrank the general Arabic rule, including for elements nested inside a verse.
- The KFGQPC file is preloaded on every page that shows a verse.

### Added
- "Qurʾān verse" block style for paragraphs (class `is-style-lq-quran`), which applies the KFGQPC face, right-to-left direction and verse sizing.

## 1.1.0 (2026-09-25)

### Added
- Three pages from the keyword research, in both languages: Sūrat al-Qadr (Surah 97), The Last Ten Nights of Ramadan, and Laylat al-Qadr Duʿāʾ.
- Title tag and meta description for every guide page, stored per page and prefilled by setup from the keyword plan (docs/seo.md).
- "Search appearance" box on the page editor with live character counts (65 for titles, 130 for descriptions).
- Search tab in Appearance > Lailatulqadar listing every title tag and description with its length.
- Automatic hand-over to Yoast SEO, Rank Math, SEOPress, All in One SEO or The SEO Framework: when one is active the theme prints no title or description of its own.
- Setup renames untouched drafts (no content) to the current titles and slugs, so renamed pages carry forward.

### Changed
- Page registry reorganised around search intent. Worship becomes "Prayer and Worship on Laylat al-Qadr" (`/laylat-al-qadr-prayer/`), with duʿāʾ moved to its own page; Malay "Ibadat dan Doa" becomes "Amalan Malam Lailatulqadar"; Sources becomes "Hadith and Sources".
- Header menu: What it is, Surah, When, Signs, Prayer, Duʿāʾ. The reading path gains the three new pages.
- English front-page introduction names the Night of Power and the spelling Laylatul Qadr once each.

### Fixed
- Setup no longer adopts a page belonging to the other language when two slugs coincide.

## 1.0.1 (2026-09-25)

### Changed
- Qurʾānic text now uses KFGQPC HAFS Uthmanic Script (King Fahd Glorious Quran Printing Complex), shipped as the original unmodified TTF under its licence. Applied to the front-page verse and to any element with the class `lq-quran`.
- Noto Naskh Arabic replaces Amiri for all other Arabic: hadith, duʿāʾ and Arabic terms in running text. Subset to Arabic ranges (83 KB) and loaded only on pages containing Arabic.
- The settings screen preview uses the KFGQPC Hafs face.

### Fixed
- Sūrat al-Qadr 97:3 on both front pages now uses the verified KFGQPC Hafs text with its verse marker. The previous text omitted the shaddah on مِّن.

### Removed
- Amiri font files.

## 1.0.0 (2026-09-25)

### Added
- Child theme of Twenty Twenty-Five for lailatulqadar.guide.
- Night colour scheme (default), dawn scheme, and an option to follow the visitor's device; configurable accent colour for each scheme.
- Self-hosted Literata and Amiri typefaces, subset to the characters the site uses.
- Guide menu block with three sets: header links, numbered reading path and footer. Only published pages appear.
- Language switcher block for Polylang.
- Setup routine that creates eleven guide pages in English and Malay, links the translations, sets the static front page and gives the site title its Malay form. Runs on the first admin visit after activation and on demand from the Tools tab.
- Tabbed settings screen at Appearance > Lailatulqadar: General, Languages, Colours, Tools.
- English and Malay front-page patterns, header and footer parts, and front page, page and 404 templates.
- Malay (`ms_MY`) translation of front-end interface strings.
