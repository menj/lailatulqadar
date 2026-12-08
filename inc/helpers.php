<?php
/**
 * Shared helpers: settings, language detection and the guide page registry.
 *
 * @package Lailatulqadar
 */

defined( 'ABSPATH' ) || exit;

const LQ_OPTION       = 'lailatulqadar_settings';
const LQ_PAGES_OPTION = 'lailatulqadar_pages';

/**
 * Default settings.
 *
 * @return array
 */
function lq_default_settings() {
	return array(
		'primary_slug'            => 'en',
		'secondary_slug'          => 'ms',
		'primary_label'           => 'English',
		'secondary_label'         => 'Bahasa Melayu',
		'site_name_secondary'     => 'Lailatulqadar',
		'footer_note_primary'     => '',
		'footer_note_secondary'   => '',
		'scheme'                  => 'night',
		'scheme_toggle'           => 'show',
		'accent_night'            => '#c9a85c',
		'accent_dawn'             => '#7a5a14',
		'calligraphy_id'          => 0,
		'login_tagline_primary'   => '',
		'login_tagline_secondary' => '',
		'login_note_primary'      => '',
		'login_note_secondary'    => '',
		'verify_google'           => '',
		'verify_bing'             => '',
		'author_name'             => '',
		'author_url'              => '',
		'ramadan_year'            => '',
		'ramadan_start'           => '',
		'ramadan_alt'             => '',
		'ctx_own'                 => '1',
		'commons_featured'        => '1',
		'ctx_sister'              => '1',
		'ctx_own_max'             => '4',
		'ctx_sister_max'          => '3',
		'ctx_extra'               => '',
		'ctx_extra_ms'            => '',
		'ctx_exclude'             => '',
		'sec_xmlrpc_off'          => '1',
		'sec_app_passwords_off'   => '1',
		'sec_rest_lock'           => '1',
		'sec_spam_gate'           => '1',
		'sec_gone'                => '1',
		// Reading and sharing tab (1.17.0).
		'rpb_enabled'             => '1',
		'rpb_color'               => '',
		'rpb_height'              => '3',
		'rpb_position'            => 'top',
		'rpb_types'               => 'page',
		'social_footer'           => '1',
		'social_x'                => '',
		'social_facebook'         => '',
		'social_youtube'          => '',
		'social_instagram'        => '',
		'social_tiktok'           => '',
		'social_threads'          => '',
		'social_bluesky'          => '',
		'social_mastodon'         => '',
		'social_telegram'         => '',
		'social_whatsapp'         => '',
		'social_signal'           => '',
		'social_line'             => '',
		'social_discord'          => '',
		'social_reddit'           => '',
		'social_pinterest'        => '',
		'social_spotify'          => '',
		'social_soundcloud'       => '',
		'social_vimeo'            => '',
		'social_substack'         => '',
		'social_medium'           => '',
		'social_github'           => '',
		'social_goodreads'        => '',
		'social_wikipedia'        => '',
		'prefsrc_mode'            => 'link',
		'prefsrc_footer'          => '1',
		'prefsrc_guide'           => '1',
		'pretty_search'           => '1',
		'search_base'             => 'search',
	);
}

/**
 * Read one setting, falling back to its default.
 *
 * @param string $key Setting key.
 * @return string
 */
function lq_setting( $key ) {
	$settings = wp_parse_args( (array) get_option( LQ_OPTION, array() ), lq_default_settings() );
	return isset( $settings[ $key ] ) ? $settings[ $key ] : '';
}

/**
 * Role of a page: 'secondary' for the Malay home and every page beneath it
 * (or marked Malay), 'primary' otherwise.
 *
 * @param int $id Page or post ID.
 * @return string
 */
function lq_role_of( $id ) {
	$id = (int) $id;
	if ( ! $id ) {
		return 'primary';
	}
	if ( 'ms' === get_post_meta( $id, '_lq_lang', true ) ) {
		return 'secondary';
	}
	$map  = lq_page_map();
	$home = empty( $map['secondary']['home'] ) ? 0 : (int) $map['secondary']['home'];
	if ( $home && ( $id === $home || in_array( $home, array_map( 'intval', get_post_ancestors( $id ) ), true ) ) ) {
		return 'secondary';
	}
	if ( ! empty( $map['secondary'] ) && in_array( $id, array_map( 'intval', (array) $map['secondary'] ), true ) ) {
		return 'secondary';
	}
	return 'primary';
}

/**
 * Current language role: 'primary' (English) or 'secondary' (Malay).
 *
 * The theme handles both languages itself: the Malay pages live beneath the
 * Malay home at /ms/. Singular views take the role of the page; other views
 * (search, archives, not found) follow the address, or ?lang=ms.
 *
 * @return string
 */
function lq_current_role() {
	static $role = null;
	if ( null !== $role ) {
		return $role;
	}
	if ( ! did_action( 'wp' ) ) {
		return 'primary';
	}
	if ( is_singular() ) {
		$role = lq_role_of( get_queried_object_id() );
		return $role;
	}
	$path   = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ), '/' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$base   = trim( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );
	$path   = '' !== $base && ( $path === $base || 0 === strpos( $path, $base . '/' ) ) ? trim( substr( $path, strlen( $base ) ), '/' ) : $path;
	$prefix = lq_setting( 'secondary_slug' );
	$lang   = isset( $_GET['lang'] ) && is_string( $_GET['lang'] ) ? sanitize_key( wp_unslash( $_GET['lang'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$role   = ( $prefix === $path || 0 === strpos( $path, $prefix . '/' ) || $prefix === $lang ) ? 'secondary' : 'primary';
	return $role;
}

/**
 * Whether the current view is a language's home page (the English front
 * page or the Malay home at /ms/).
 *
 * @return bool
 */
function lq_is_home() {
	if ( is_front_page() ) {
		return true;
	}
	$map = lq_page_map();
	return is_page() && ! empty( $map['secondary']['home'] ) && (int) $map['secondary']['home'] === get_queried_object_id();
}

/**
 * The same guide page in the other language, if it exists.
 *
 * @param int $id Page ID.
 * @return int Page ID or 0.
 */
function lq_translation_of( $id ) {
	$map  = lq_page_map();
	$role = lq_role_of( $id );
	$key  = array_search( (int) $id, array_map( 'intval', isset( $map[ $role ] ) ? (array) $map[ $role ] : array() ), true );
	$to   = 'secondary' === $role ? 'primary' : 'secondary';
	if ( false === $key || empty( $map[ $to ][ $key ] ) ) {
		$other = (int) get_post_meta( $id, '_lq_translation', true );
		return $other && get_post( $other ) ? $other : 0;
	}
	return (int) $map[ $to ][ $key ];
}

/**
 * The guide pages the theme creates and manages.
 *
 * Each entry holds a title (the H1), slug, short menu label, title tag
 * (seo), meta description and focus keyword per language role, plus the menu sets it
 * belongs to: header, path (reading order) and footer. The order of the
 * entries is the reading order. Keyword targets: docs/seo.md.
 *
 * The definitions are data in inc/data/pages.json, read with json_decode()
 * and never executed. A file that is missing or not valid JSON gives an
 * empty list, and setup does not run until it can be read.
 *
 * @return array
 */
function lq_page_definitions() {
	static $defs = null;
	if ( null === $defs ) {
		$file = LQ_DIR . '/inc/data/pages.json';
		$defs = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : null; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		$defs = is_array( $defs ) ? $defs : array();
	}
	return $defs;
}

/**
 * The chapters of the reading path on the front page, in reading order:
 * each a list of page keys with a heading per language role. Data only,
 * from inc/data/path-chapters.json.
 *
 * @return array[] Each chapter: keys (string[]), primary, secondary.
 */
function lq_path_chapters() {
	static $chapters = null;
	if ( null === $chapters ) {
		$file     = LQ_DIR . '/inc/data/path-chapters.json';
		$data     = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : null; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		$chapters = array();
		foreach ( is_array( $data ) ? $data : array() as $chapter ) {
			if ( is_array( $chapter ) && ! empty( $chapter['keys'] ) && is_array( $chapter['keys'] ) && isset( $chapter['primary'], $chapter['secondary'] ) ) {
				$chapters[] = $chapter;
			}
		}
	}
	return $chapters;
}

/**
 * Group reading-path items into the chapters of lq_path_chapters(). The
 * order of the items is kept: each key of each chapter must name the next
 * item in turn, and every item must be taken. When the items and the
 * chapters do not line up (a page added to or missing from the path), the
 * result is empty and the caller prints the plain list.
 *
 * @param array[]     $items Items from lq_menu_items( 'path', ... ).
 * @param string|null $role  primary or secondary; the current view's when null.
 * @return array[] Each group: heading, start (number of its first item), items.
 */
function lq_path_groups( $items, $role = null ) {
	$role   = null === $role ? lq_current_role() : $role;
	$groups = array();
	$i      = 0;
	foreach ( lq_path_chapters() as $chapter ) {
		$group = array(
			'heading' => (string) $chapter[ 'secondary' === $role ? 'secondary' : 'primary' ],
			'start'   => $i + 1,
			'items'   => array(),
		);
		foreach ( $chapter['keys'] as $key ) {
			if ( ! isset( $items[ $i ] ) || $items[ $i ]['key'] !== $key ) {
				return array();
			}
			$group['items'][] = $items[ $i ];
			++$i;
		}
		$groups[] = $group;
	}
	return count( $items ) === $i ? $groups : array();
}

/**
 * Stored page IDs, keyed by role then page key.
 *
 * @return array
 */
function lq_page_map() {
	$map = get_option( LQ_PAGES_OPTION, array() );
	return is_array( $map ) ? $map : array();
}

/**
 * Published guide pages for one menu set in the current language.
 *
 * Draft pages are skipped, so a page appears in menus only once published,
 * unless $upcoming asks for them (the reading path lists them unlinked).
 *
 * @param string $set      header, path, footer or sitemap (every page).
 * @param bool   $upcoming Also list pages not yet published.
 * @return array[] Each item: key, id, url, title, short, upcoming.
 */
function lq_menu_items( $set, $upcoming = false ) {
	$role  = lq_current_role();
	$map   = lq_page_map();
	$items = array();

	foreach ( lq_page_definitions() as $key => $def ) {
		$member = 'sitemap' === $set ? 'sitemap' !== $key : in_array( $set, $def['sets'], true );
		if ( ! $member ) {
			continue;
		}
		$id        = empty( $map[ $role ][ $key ] ) ? 0 : (int) $map[ $role ][ $key ];
		// A page that a newer page supersedes leaves every menu (inc/supersede.php).
		if ( $id && function_exists( 'lq_superseded_ids' ) && in_array( $id, lq_superseded_ids(), true ) ) {
			continue;
		}
		$published = $id && 'publish' === get_post_status( $id );
		if ( ! $published && ! $upcoming ) {
			continue;
		}
		$items[] = array(
			'key'      => $key,
			'id'       => $id,
			'url'      => $published ? get_permalink( $id ) : '',
			'title'    => $published ? get_the_title( $id ) : $def[ $role ]['title'],
			'short'    => $def[ $role ]['short'],
			'upcoming' => ! $published,
		);
	}

	return $items;
}

/**
 * Words of visible text in a page, ignoring markup.
 *
 * @param int $id Page ID.
 * @return int
 */
function lq_word_count( $id ) {
	// str_word_count() knows only unaccented ASCII letters and would split
	// "Ṣaḥīḥ" or "ʿĀʾishah" into fragments; count Unicode words instead. A
	// word starts with a letter or digit and may continue through letters,
	// digits, combining marks, apostrophes and hyphens.
	$text = wp_strip_all_tags( do_shortcode( (string) get_post_field( 'post_content', $id ) ) );
	$hits = preg_match_all( '/[\p{L}\p{N}][\p{L}\p{M}\p{N}\'’ʾʿ-]*/u', $text );
	return false === $hits ? 0 : (int) $hits;
}

/**
 * Status of every guide page in both languages, for the Tools tab.
 *
 * Each row: key, role, id, title, status (missing, draft, publish, other),
 * words, and state: live, ready (draft with content), unwritten (draft
 * with little or no text), empty-live (published with little or no text),
 * or missing.
 *
 * @return array
 */
function lq_page_status_report() {
	$map  = lq_page_map();
	$rows = array();
	$skip = array( 'home', 'sitemap' ); // Built from blocks, with little prose.
	foreach ( array( 'primary', 'secondary' ) as $role ) {
		foreach ( lq_page_definitions() as $key => $def ) {
			$id     = empty( $map[ $role ][ $key ] ) ? 0 : (int) $map[ $role ][ $key ];
			$status = $id ? get_post_status( $id ) : 'missing';
			$words  = $id ? lq_word_count( $id ) : 0;
			$thin   = ! in_array( $key, $skip, true ) && $words < 150;
			if ( ! $id || ! $status ) {
				$state = 'missing';
			} elseif ( 'publish' === $status ) {
				$state = $thin ? 'empty-live' : 'live';
			} elseif ( 'draft' === $status || 'pending' === $status ) {
				$state = $thin ? 'unwritten' : 'ready';
			} else {
				$state = $status;
			}
			$rows[] = array(
				'key'    => $key,
				'role'   => $role,
				'id'     => $id,
				'title'  => $id ? get_the_title( $id ) : $def[ $role ]['title'],
				'status' => $status,
				'words'  => $words,
				'state'  => $state,
			);
		}
	}
	return $rows;
}

/**
 * The logo mark as inline SVG: a lantern with an onion dome, an arched
 * window lit by a flame and a stepped base, set against a crescent with a
 * star. The "icon" variant drops the crescent and star for very small sizes.
 * Colours come from CSS (.lq-mark__metal, __glass, __glow, __flame, __cut,
 * __ring, __crescent, __star).
 *
 * @param string $variant full or icon.
 * @return string
 */
function lq_mark_svg( $variant = 'full' ) {
	$lantern = '<circle class="lq-mark__ring" cx="24" cy="3.4" r="1.7"/><path class="lq-mark__metal" d="M14.5 17.2 C14.5 12.2 19.5 10.2 24 5.2 C28.5 10.2 33.5 12.2 33.5 17.2 Z"/><path class="lq-mark__cut" d="M24 6.6 C21.6 10.4 20.7 13.6 21.1 17.2 M24 6.6 C26.4 10.4 27.3 13.6 26.9 17.2"/><rect class="lq-mark__metal" x="13" y="17" width="22" height="2.8" rx="1"/><rect class="lq-mark__glass" x="15.4" y="20.9" width="17.2" height="14.4" rx="1.2"/><path class="lq-mark__glow" d="M19.8 35.3 V27.6 A4.2 4.2 0 0 1 28.2 27.6 V35.3 Z"/><path class="lq-mark__flame" d="M24 26.4 Q27 30.1 24 33.6 Q21 30.1 24 26.4 Z"/><rect class="lq-mark__metal" x="13" y="35.3" width="22" height="2.8" rx="1"/><rect class="lq-mark__metal" x="10.5" y="38.9" width="27" height="2.8" rx="1.4"/>';
	$extra   = 'icon' === $variant ? array( '', '' ) : array( '<path class="lq-mark__crescent" d="M27 4.6 A19.5 19.5 0 1 0 44.2 30.5 A16.4 16.4 0 1 1 27 4.6 Z"/>', '<path class="lq-mark__star" d="M40.5 9l1.2 3.1 3.1 1.2-3.1 1.2-1.2 3.1-1.2-3.1-3.1-1.2 3.1-1.2z"/>' );
	return '<svg viewBox="0 0 48 48" focusable="false" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">' . $extra[0] . $lantern . $extra[1] . '</svg>';
}

/**
 * The Arabic calligraphy of ليلة القدر for the logo lockup.
 *
 * Uses the image chosen on the General tab (a transparent PNG or an SVG,
 * recoloured by CSS to the scheme's gold); until one is chosen, the words
 * are typeset in Arslan Wessam B, the theme's display Arabic face.
 *
 * @param string $class Extra class for sizing in context.
 * @return string
 */
function lq_calligraphy_html( $class = '' ) {
	$id  = (int) lq_setting( 'calligraphy_id' );
	$url = $id ? wp_get_attachment_url( $id ) : '';
	if ( $url ) {
		$meta  = wp_get_attachment_metadata( $id );
		$ratio = ( ! empty( $meta['width'] ) && ! empty( $meta['height'] ) ) ? $meta['width'] / $meta['height'] : 3;
		return sprintf(
			'<span class="lq-calli lq-calli--image %1$s" role="img" aria-label="%2$s" lang="ar" style="--lq-calli-src:url(\'%3$s\');--lq-calli-ratio:%4$s"></span>',
			esc_attr( $class ),
			esc_attr( 'ليلة القدر' ),
			esc_url( $url ),
			esc_attr( round( $ratio, 4 ) )
		);
	}
	return sprintf( '<span class="lq-calli lq-calli--type %s" lang="ar" dir="rtl">ليلة القدر</span>', esc_attr( $class ) );
}

/**
 * [lq_lanah] The curse "laʿnat Allāh" (the curse of God) after the name of
 * Paul of Tarsus, as calligraphy (images/lanat-allah.svg, drawn as a mask in
 * the scheme's accent, so it follows night, dawn and the Colours settings).
 * The words stay inside, visually hidden, for screen readers, search and a
 * copy and paste, and show as written where the mask cannot draw. It appears
 * only where content places the shortcode, by hand and rarely; no shipped
 * article uses it.
 *
 * @return string
 */
function lq_lanah_shortcode() {
	$words = 'laʿnat Allāh, the curse of God';
	return '<span class="lq-lanah" lang="ar-Latn" title="' . esc_attr( $words ) . '"><span class="lq-lanah__text">' . esc_html( $words ) . '</span></span>';
}
add_shortcode( 'lq_lanah', 'lq_lanah_shortcode' );

/**
 * A one-line summary of a guide page for the front page cards: its meta
 * description from the registry without the closing call to action
 * ("Read more.", "Baca lanjut."), which suits a search result but not a
 * card that is already a link. Registry text only, never editor input, so
 * the [lq_ramadan] year in it may be expanded.
 *
 * @param string      $key  Page key.
 * @param string|null $role primary or secondary; the current view's when null.
 * @return string
 */
function lq_page_summary( $key, $role = null ) {
	$role = null === $role ? lq_current_role() : $role;
	$defs = lq_page_definitions();
	if ( empty( $defs[ $key ][ $role ]['meta'] ) ) {
		return '';
	}
	$text = trim( do_shortcode( (string) $defs[ $key ][ $role ]['meta'] ) );
	// The last sentence, when the text has more than one: the call to action.
	$cut = preg_replace( '/(?<=[.?!])\s+[^.?!]+[.?!]$/u', '', $text );
	return is_string( $cut ) && '' !== $cut ? $cut : $text;
}

/**
 * Reading minutes of a page, cached until the page changes, so a list of
 * every guide page does not count the words of each on every view.
 *
 * @param int $id Page ID.
 * @return int
 */
function lq_reading_minutes_cached( $id ) {
	$id  = (int) $id;
	$key = 'lq_rmin_' . $id . '_' . md5( (string) get_post_modified_time( 'U', true, $id ) );
	$min = get_transient( $key );
	if ( false === $min ) {
		$min = function_exists( 'lailatulqadar_reading_minutes' ) ? lailatulqadar_reading_minutes( $id ) : max( 1, (int) round( lq_word_count( $id ) / 200 ) );
		set_transient( $key, (int) $min, WEEK_IN_SECONDS );
	}
	return (int) $min;
}

/**
 * A line icon for a guide page, for the front page cards: plain geometric
 * shapes (crescent, book, calendar, arch, lantern), never figures, as
 * .claude/FARUQI.md asks of the sites' ornament. Decorative, so hidden
 * from assistive technology. Fixed markup, no input.
 *
 * @param string $key Page key.
 * @return string SVG markup, or '' for an unknown key.
 */
function lq_page_icon( $key ) {
	$paths = array(
		// A path that sets out: a circle with a forward arrow.
		'start'   => '<circle cx="12" cy="12" r="9"/><path d="M8 12h8M13 8l4 4-4 4"/>',
		// Crescent and star.
		'what'    => '<path d="M15 3.5a8.5 8.5 0 1 0 5.5 14 7 7 0 0 1-5.5-14z"/><path d="M18 5l.7 1.5 1.6.2-1.2 1.1.3 1.6-1.4-.8-1.4.8.3-1.6-1.2-1.1 1.6-.2z"/>',
		// An open book.
		'surah'   => '<path d="M12 6c-2-1.5-5-2-8-1.5V19c3-.5 6 0 8 1.5 2-1.5 5-2 8-1.5V4.5C17 4 14 4.5 12 6z"/><path d="M12 6v14.5"/>',
		// A calendar.
		'when'    => '<rect x="3.5" y="5" width="17" height="15" rx="2"/><path d="M3.5 9.5h17M8 3v4M16 3v4M8 13.5h2M14 13.5h2M8 17h2"/>',
		// Three stars in the night.
		'last10'  => '<path d="M7 4l1 2.2 2.4.3-1.8 1.6.5 2.4L7 9.3 4.9 10.5l.5-2.4L3.6 6.5 6 6.2z"/><path d="M17 9l1 2.2 2.4.3-1.8 1.6.5 2.4-2.1-1.2-2.1 1.2.5-2.4-1.8-1.6 2.4-.3z"/><path d="M9.5 15l.8 1.6 1.7.2-1.3 1.2.4 1.7-1.6-.9-1.5.9.3-1.7-1.2-1.2 1.7-.2z"/>',
		// A sun rising without rays.
		'signs'   => '<path d="M5 17a7 7 0 0 1 14 0"/><path d="M2.5 17h19M6 20.5h12"/>',
		// A prayer niche.
		'worship' => '<path d="M5 21V11a7 7 0 0 1 14 0v10"/><path d="M9 21v-7a3 3 0 0 1 6 0v7M3 21h18"/>',
		// A lantern, the site's own mark.
		'dua'     => '<path d="M12 2.5v2M9.5 4.5h5l1.5 3h-8z"/><path d="M8 7.5h8l1 9.5H7z"/><path d="M12 10.5c1.2 1.4 1.2 2.8 0 4.2-1.2-1.4-1.2-2.8 0-4.2z"/><path d="M9 17h6l-1 3h-4z"/>',
		// A clock.
		'planner' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 2"/>',
		// A question in a circle.
		'faq'     => '<circle cx="12" cy="12" r="9"/><path d="M9.5 9.5a2.5 2.5 0 1 1 3.5 2.3c-.7.3-1 .9-1 1.7V14"/><path d="M12 17h.01"/>',
		// A written page.
		'sources' => '<path d="M6 3h9l4 4v14H6z"/><path d="M15 3v4h4M9 11h7M9 14.5h7M9 18h4"/>',
		// A balance.
		'dilemma' => '<path d="M12 3v18M7 21h10M5 7h14M12 5V3"/><path d="M5 7l-2.5 6a3 3 0 0 0 5 0zM19 7l-2.5 6a3 3 0 0 0 5 0z"/>',
	);
	if ( ! isset( $paths[ $key ] ) ) {
		return '';
	}
	return '<svg class="lq-gcard__icon" viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[ $key ] . '</svg>';
}

/**
 * The eight-pointed star (two squares, one turned) that marks a chapter.
 * Decorative and fixed.
 *
 * @return string SVG markup.
 */
function lq_star_svg() {
	return '<svg class="lq-chapter__star" viewBox="0 0 40 40" aria-hidden="true" focusable="false"><rect x="8" y="8" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.5"/><rect x="8" y="8" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.5" transform="rotate(45 20 20)"/></svg>';
}
