<?php
/**
 * Plugin Name: Leafwell Hair Lab enhancements
 * Description: A search description and a concept-site label. Leafwell product names and links in place of the old brand, product descriptions, a tidy header and no dead social links. Built by Taje Thomas.
 * Version: 2.1.0
 * Author: Taje Thomas
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
defined( 'TAJE_SITE_DESC' ) || define( 'TAJE_SITE_DESC', 'Leafwell Hair Lab: plant-based hair oils and care for every curl type, with a quick hair quiz to find your routine. A concept shop. Designed and Developed by Tajé Pierre André Thomas.' );
defined( 'TAJE_SITE_IMG' ) || define( 'TAJE_SITE_IMG', '' );

/* ---- Shared portfolio extras: search description + concept label ---- */
if ( ! function_exists( 'taje_polish_meta' ) ) {
	function taje_polish_desc() {
		$d = TAJE_SITE_DESC;
		if ( is_singular() && ! is_front_page() ) {
			$p = get_queried_object();
			$t = '';
			if ( $p && ! empty( $p->post_excerpt ) ) {
				$t = $p->post_excerpt;
			} elseif ( $p && ! empty( $p->post_content ) ) {
				$t = $p->post_content;
			}
			$t = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( strip_shortcodes( $t ) ) ) );
			if ( strlen( $t ) > 60 ) {
				$d = wp_html_excerpt( $t, 155, '…' );
			}
		}
		return $d;
	}
	function taje_polish_meta() {
		if ( is_admin() ) {
			return;
		}
		$d     = esc_attr( taje_polish_desc() );
		$title = esc_attr( wp_get_document_title() );
		echo "\n" . '<meta name="description" content="' . esc_attr( $d ) . '">' . "\n";
		echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n" . '<meta property="og:description" content="' . esc_attr( $d ) . '">' . "\n";
		echo '<meta property="og:type" content="website">' . "\n" . '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . "\">\n";
		if ( TAJE_SITE_IMG ) {
			echo '<meta property="og:image" content="' . esc_url( home_url( TAJE_SITE_IMG ) ) . "\">\n<meta name=\"twitter:card\" content=\"summary_large_image\">\n";
		}
	}
	add_action( 'wp_head', 'taje_polish_meta', 1 );

	function taje_polish_label() {
		if ( is_admin() ) {
			return;
		}
		echo '<div class="taje-concept-note" role="note"><span>Concept site</span> Designed and Developed by Tajé Pierre André Thomas as a portfolio piece. Names, prices and orders are samples; nothing here is a real business or takes real payments.</div>';
		echo '<style>.taje-concept-note{background:#14141a;color:#ececf1;font:500 13px/1.5 system-ui,-apple-system,"Segoe UI",sans-serif;text-align:center;padding:12px 16px;margin:0}.taje-concept-note span{display:inline-block;background:#ececf1;color:#14141a;font-weight:700;letter-spacing:.04em;text-transform:uppercase;font-size:11px;padding:2px 8px;border-radius:999px;margin-right:6px}.lw-demo-btn::before{content:none!important;display:none!important}</style>';
	// Dropdown parents that link to "#": point them at their first sub-page so tapping them goes somewhere.
		echo '<script>document.querySelectorAll(\'li.menu-item-has-children > a[href="#"]\').forEach(function(a){var s=a.parentNode.querySelector(".sub-menu a[href]:not([href=\\"#\\"])");if(s){a.setAttribute("href",s.getAttribute("href"));}});</script>';
	}
	add_action( 'wp_footer', 'taje_polish_label', 99 );

	// Status of the one-time clean-ups (counts only), for checking the changes went through.
	add_action(
		'template_redirect',
		function () {
			if ( ! isset( $_GET['taje_polish_report'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only query value used for display; nothing is saved.
				return;
			}
			global $wpdb;
			$rows = $wpdb->get_results( "SELECT option_name, option_value FROM {$wpdb->options} WHERE option_name LIKE 'taje\\_%\\_v1'", ARRAY_A );
			wp_send_json(
				array(
					'site'   => get_bloginfo( 'name' ),
					'polish' => '1.0.0',
					'runs'   => $rows,
				)
			);
		}
	);
}

/* ---- Shared site helpers (Taje Thomas portfolio) ---- */
if ( ! function_exists( 'taje_site_buffer' ) ) {
	// Page-level text fixes run on the finished HTML, so they reach content, menus and template parts alike.
	function taje_site_buffer( $html ) {
		if ( stripos( $html, '<html' ) === false ) {
			return $html;
		}
	// Footer social links that point at nothing (bare instagram.com, tiktok.com home): drop the list item.
		$html = preg_replace( '#<li\b[^>]*>\s*<a\b[^>]*href="https?://(?:www\.)?(?:instagram\.com/+|tiktok\.com/\?lang=en|facebook\.com/?)"[^>]*>.*?</a>\s*</li>#is', '', $html );
		$map  = apply_filters( 'taje_site_strtr', array() );
		if ( $map ) {
			$html = strtr( $html, $map );
		}
		foreach ( (array) apply_filters( 'taje_site_regex', array() ) as $re => $rep ) {
			$html = preg_replace( $re, $rep, $html );
		}
		return $html;
	}
	add_action(
		'template_redirect',
		function () {
			if ( is_admin() || wp_doing_ajax() || is_feed() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || isset( $_GET['taje_polish_report'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only query value used for display; nothing is saved.
				return;
			}
			ob_start( 'taje_site_buffer' );
		},
		1
	);
	// Jamaican dollars read as J$ with no cents, the way local shops price.
	function taje_site_jmd() {
		add_filter(
			'woocommerce_currency_symbol',
			function ( $s, $c ) {
				return $c === 'JMD' ? 'J$' : $s;
			},
			20,
			2
		);
		add_filter(
			'wc_get_price_decimals',
			function ( $d ) {
				return function_exists( 'get_woocommerce_currency' ) && get_woocommerce_currency() === 'JMD' ? 0 : $d;
			},
			20
		);
		add_filter(
			'woocommerce_price_format',
			function ( $f ) {
				return function_exists( 'get_woocommerce_currency' ) && get_woocommerce_currency() === 'JMD' ? '%1$s%2$s' : $f;
			},
			20
		);
	}
	// One-time jobs, logged in an option so ?taje_polish_report=1 shows they ran.
	function taje_site_once( $key, $callback ) {
		add_action(
			'init',
			function () use ( $key, $callback ) {
				if ( get_option( $key ) ) {
					return;
				}
				if ( ! add_option( $key, 'running', '', 'no' ) ) {
					return;
				}
				$log = call_user_func( $callback );
				update_option( $key, is_string( $log ) ? $log : wp_json_encode( $log ), false );
			},
			40
		);
	}
}

add_filter(
	'taje_site_strtr',
	function ( $m ) {
		$m['>▶ Try the demo account<']       = '>Try the demo account<';
		$m['>&#9654; Try the demo account<'] = '>Try the demo account<';
		return $m;
	}
);
// Home-page links still carried the old product addresses; point them at the new ones.
add_filter(
	'taje_site_regex',
	function ( $r ) {
		$r['#/product/(?:vital-?strandz|leafwell-strandz)-([a-z]+)-(\d+oz)/#i'] = '/product/leafwell-$1-$2/';
		return $r;
	}
);

/* ---- Products: old-brand names and links, and empty descriptions ---- */
taje_site_once(
	'taje_lw_products_v1',
	function () {
		if ( ! function_exists( 'wc_get_products' ) ) {
			return 'no woo';
		}
		$lines = array(
			'soothe'     => array( 'Calms itchy, tight or sensitive scalps.', 'Aloe, chamomile and oat extract settle irritation and flaking, so it suits scalps under braids, wigs and protective styles.' ),
			'balance'    => array( 'Rebalances scalps that swing oily or dry.', 'Tea tree, rosemary and jojoba keep roots fresh for longer without drying out your ends.' ),
			'detox'      => array( 'Lifts product build-up and pollution residue.', 'Charcoal, apple cider vinegar and mint clear build-up between wash days, so the rest of your routine works better. Use once or twice a week.' ),
			'invigorate' => array( 'Wakes up the scalp for fuller-looking growth.', 'Peppermint, caffeine and biotin boost circulation at the root. Best for thinning edges and slow growth, used daily for at least 8 weeks.' ),
			'complete'   => array( 'An everyday all-rounder for strong, shiny hair.', 'Argan, castor and vitamin E nourish the scalp and add shine. A good first serum if you have no particular concern.' ),
		);
		$log   = array();
		foreach ( wc_get_products(
			array(
				'limit'  => -1,
				'status' => array( 'publish', 'private', 'draft' ),
			)
		) as $p ) {
			$name = $p->get_name();
			$new  = trim( preg_replace( '/\b(vital\s*strandz|leafwell\s*strandz)\b/i', 'Leafwell', $name ) );
			$line = '';
			foreach ( $lines as $k => $v ) {
				if ( stripos( $new, $k ) !== false ) {
							$line = $k;
							break;
				}
			}
			$size    = preg_match( '/(\d+)\s*oz/i', $new, $mm ) ? $mm[1] . 'oz' : '';
			$changed = false;
			if ( $new !== $name ) {
				$p->set_name( $new );
				$changed = true;
			}
			if ( $line ) {
				$slug = 'leafwell-' . $line . ( $size ? '-' . $size : '' );
				if ( $p->get_slug() !== $slug ) {
					$p->set_slug( $slug );
					$changed = true;
				}
				if ( trim( wp_strip_all_tags( $p->get_short_description() ) ) === '' ) {
					$p->set_short_description( $lines[ $line ][0] );
					$changed = true;
				}
				if ( strlen( trim( wp_strip_all_tags( $p->get_description() ) ) ) < 40 ) {
					$p->set_description( '<p>' . $lines[ $line ][1] . '</p><ul><li>Organic, vegan and Fair Trade</li><li>Free of sulphates, parabens and mineral oil</li><li>Apply 4 to 6 drops along each part, massage for 60 seconds, no rinse</li></ul>' );
					$changed = true;
				}
			}
			if ( $changed ) {
				$p->save();
				$log[] = $p->get_id() . '>' . $p->get_slug();
			}
		}
		return implode( ' | ', $log );
	}
);
