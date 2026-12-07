<?php
/**
 * Plugin Name: Simple Testimonials by Factor1
 * Plugin URI:  https://github.com/factor1/simple-testimonials
 * Description: A simple & straight forward WordPress plugin that allows you to create testimonials with citations and categories. Requires Advanced Custom Fields PRO.
 * Version:     1.1.0
 * Author:      Factor1 Studios
 * Author URI:  https://www.factor1studios.com
 * Update URI:  false
 *
 * @package Simple_Testimonials
 */

defined( 'ABSPATH' ) || exit;

define( 'SIMPLE_TESTIMONIALS_VERSION', '1.1.0' );
define( 'SIMPLE_TESTIMONIALS_DIR', __DIR__ );

/**
 * Is ACF PRO (any version) installed and active?
 *
 * Checks several signals because ACF has exposed "pro" differently across
 * major versions: the ACF_PRO constant, acf_is_pro() (newer 6.x), and the
 * 'pro' setting (5.x and later). Any one of them is enough.
 *
 * @return bool
 */
function simple_testimonials_has_acf_pro() {
	if ( ! class_exists( 'ACF' ) ) {
		return false;
	}

	if ( defined( 'ACF_PRO' ) && ACF_PRO ) {
		return true;
	}

	if ( function_exists( 'acf_is_pro' ) && acf_is_pro() ) {
		return true;
	}

	return function_exists( 'acf_get_setting' ) && (bool) acf_get_setting( 'pro' );
}

/**
 * Block activation on a site without ACF PRO.
 */
function simple_testimonials_activate() {
	if ( simple_testimonials_has_acf_pro() ) {
		return;
	}

	wp_die(
		esc_html__( 'Simple Testimonials requires Advanced Custom Fields PRO. Install and activate ACF PRO, then activate this plugin again.', 'simple-testimonials' ),
		esc_html__( 'Plugin dependency missing', 'simple-testimonials' ),
		array( 'back_link' => true )
	);
}
register_activation_hook( __FILE__, 'simple_testimonials_activate' );

/**
 * Load the plugin only when ACF PRO is available.
 *
 * Runs on plugins_loaded so every active plugin (including ACF PRO) has
 * loaded first, regardless of folder order. If ACF PRO is missing, nothing
 * is registered and an admin notice is shown. The plugin stays active so it
 * comes back on its own once ACF PRO is active again (for example after a
 * failed or in-progress ACF update), instead of silently staying off.
 */
function simple_testimonials_bootstrap() {
	if ( ! simple_testimonials_has_acf_pro() ) {
		add_action( 'admin_notices', 'simple_testimonials_missing_acf_notice' );
		return;
	}

	require_once SIMPLE_TESTIMONIALS_DIR . '/fields.php';
	require_once SIMPLE_TESTIMONIALS_DIR . '/inc/custom-functions.php';
	require_once SIMPLE_TESTIMONIALS_DIR . '/inc/post-type.php';
	require_once SIMPLE_TESTIMONIALS_DIR . '/inc/taxonomy.php';
}
add_action( 'plugins_loaded', 'simple_testimonials_bootstrap' );

/**
 * Admin notice shown when ACF PRO is missing.
 */
function simple_testimonials_missing_acf_notice() {
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}

	printf(
		'<div class="notice notice-error"><p>%s</p></div>',
		esc_html__( 'Simple Testimonials is disabled because Advanced Custom Fields PRO is not active. Testimonials will not load until ACF PRO is activated.', 'simple-testimonials' )
	);
}
