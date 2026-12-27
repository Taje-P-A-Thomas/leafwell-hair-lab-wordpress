<?php
/**
 * The "Product" and "Rating" columns on the Customer feedback screen show a
 * customer's details only to people who may edit that feedback.
 *
 * Loads the plugin with a few stand-in WordPress functions, so no WordPress
 * install is needed. Run: php tests/capability-test.php
 */

define( 'ABSPATH', __DIR__ . '/' );

$GLOBALS['test_hooks']   = array();
$GLOBALS['test_can']     = false;
$GLOBALS['test_checked'] = array();

function add_shortcode( ...$args ) {}
function add_filter( ...$args ) {}
function add_action( $hook, $callback, ...$args ) {
	$GLOBALS['test_hooks'][ $hook ] = $callback;
}
function current_user_can( $cap, ...$args ) {
	$GLOBALS['test_checked'][] = array( $cap, $args );
	return $GLOBALS['test_can'];
}
function get_post_meta( $id, $key, $single = false ) {
	return 'product' === $key ? 'Leafwell Moisture Mist' : 4;
}
function esc_html( $text ) {
	return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' );
}

require dirname( __DIR__ ) . '/leafwell-hair-lab/leafwell-hair-lab.php';

$fails = 0;
function check( $ok, $what ) {
	global $fails;
	echo ( $ok ? 'ok' : 'not ok' ) . " - {$what}\n";
	if ( ! $ok ) {
		++$fails;
	}
}
function column( $col, $id ) {
	ob_start();
	call_user_func( $GLOBALS['test_hooks']['manage_lw_feedback_posts_custom_column'], $col, $id );
	return ob_get_clean();
}

check( isset( $GLOBALS['test_hooks']['manage_lw_feedback_posts_custom_column'] ), 'the feedback columns are registered' );

$GLOBALS['test_can'] = false;
check( column( 'lw_product', 7 ) === '', 'no product shown without permission' );
check( column( 'lw_rating', 7 ) === '', 'no rating shown without permission' );
check( in_array( array( 'edit_post', array( 7 ) ), $GLOBALS['test_checked'], true ), 'asks whether the user may edit feedback 7' );

$GLOBALS['test_can'] = true;
check( column( 'lw_product', 7 ) === 'Leafwell Moisture Mist', 'product shown to an editor' );
check( column( 'lw_rating', 7 ) === '★★★★', 'rating shown to an editor as stars' );

exit( $fails ? 1 : 0 );
