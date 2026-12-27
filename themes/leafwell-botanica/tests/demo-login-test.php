<?php
/**
 * The "Try the demo account" link (?demo_login=1) signs a visitor in to the
 * sample customer account only: never when no one asked, never over someone
 * already signed in, and never into an account that can write or manage
 * anything, whatever its role is called.
 *
 * Loads functions.php with stand-in WordPress functions, so no WordPress
 * install is needed. Run: php tests/demo-login-test.php
 */

define( 'ABSPATH', __DIR__ . '/' );

$GLOBALS['t'] = array();

/** A redirect ends the request, so the stand-in throws and the test catches it. */
class Test_Redirect extends Exception {}

function add_action( $hook, $callback, $priority = 10, $args = 1 ) {
	$GLOBALS['t']['hooks'][ $hook ][] = $callback;
}
function add_filter( ...$args ) {}
function remove_action( ...$args ) {}
function home_url( $path = '/' ) {
	return 'https://example.test' . $path;
}
function is_user_logged_in() {
	return $GLOBALS['t']['logged_in'];
}
function get_user_by( $field, $value ) {
	return ( 'login' === $field && 'demo' === $value ) ? $GLOBALS['t']['demo'] : false;
}
function user_can( $user, $cap ) {
	return in_array( $cap, $user->caps, true );
}
function wp_set_auth_cookie( $user_id, $remember = false ) {
	$GLOBALS['t']['signed_in'] = array( $user_id, $remember );
}
function wc_get_page_permalink( $page ) {
	return 'https://example.test/my-account/';
}
function wp_safe_redirect( $url ) {
	throw new Test_Redirect( $url );
}

require dirname( __DIR__ ) . '/functions.php';

$fails = 0;
function check( $ok, $what ) {
	global $fails;
	echo ( $ok ? 'ok' : 'not ok' ) . " - {$what}\n";
	if ( ! $ok ) {
		++$fails;
	}
}

/** Visits the site with or without ?demo_login=1 and returns where it was sent ('' if nowhere). */
function visit( $ask, $demo, $logged_in = false ) {
	$_GET         = $ask ? array( 'demo_login' => '1' ) : array();
	$GLOBALS['t'] = array_merge(
		$GLOBALS['t'],
		array(
			'demo'      => $demo,
			'logged_in' => $logged_in,
			'signed_in' => null,
		)
	);
	try {
		leafwell_botanica_demo_login();
	} catch ( Test_Redirect $r ) {
		return $r->getMessage();
	}
	return '';
}
function account( $roles, $caps = array() ) {
	return (object) array(
		'ID'    => 42,
		'roles' => $roles,
		'caps'  => $caps,
	);
}

check( in_array( 'leafwell_botanica_demo_login', $GLOBALS['t']['hooks']['init'] ?? array(), true ), 'the demo sign-in runs on init' );

$customer = account( array( 'customer' ), array( 'read' ) );
check( 'https://example.test/my-account/' === visit( true, $customer ), 'the demo link signs in to the customer account and opens My account' );
check( array( 42, false ) === $GLOBALS['t']['signed_in'], '...for this browser session only (no "remember me")' );

check( '' === visit( false, $customer ) && null === $GLOBALS['t']['signed_in'], 'no sign-in without the demo link' );
check( '' === visit( true, $customer, true ) && null === $GLOBALS['t']['signed_in'], 'no sign-in over someone already signed in' );
check( '' === visit( true, false ) && null === $GLOBALS['t']['signed_in'], 'nothing happens when there is no demo account' );

foreach ( array( 'administrator', 'editor', 'shop_manager' ) as $role ) {
	check( '' === visit( true, account( array( $role ), array( 'read', 'edit_posts' ) ) ) && null === $GLOBALS['t']['signed_in'], "never signs in to a demo account with the {$role} role" );
}
check( '' === visit( true, account( array( 'author' ), array( 'read', 'edit_posts' ) ) ) && null === $GLOBALS['t']['signed_in'], 'never signs in to a demo account that can write posts (an author)' );
check( '' === visit( true, account( array( 'custom_staff' ), array( 'read', 'edit_posts' ) ) ) && null === $GLOBALS['t']['signed_in'], 'never signs in to a demo account with any role that can write' );

exit( $fails ? 1 : 0 );
