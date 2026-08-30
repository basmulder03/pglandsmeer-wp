<?php
/**
 * Plugin Name:       PG Landsmeer Core
 * Description:       Custom post types, ACF field groups, and shortcodes for the Protestantse Gemeente Landsmeer website.
 * Version:           1.0.0
 * Requires at least: 6.5
 * Requires PHP:      8.0
 * Author:            PG Landsmeer
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       pglandsmeer-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PGL_CORE_VERSION', '1.0.0' );
define( 'PGL_CORE_PATH', plugin_dir_path( __FILE__ ) );
define( 'PGL_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once PGL_CORE_PATH . 'includes/class-post-types.php';
require_once PGL_CORE_PATH . 'includes/class-taxonomies.php';
require_once PGL_CORE_PATH . 'includes/class-acf-fields.php';
require_once PGL_CORE_PATH . 'includes/class-activiteiten-recurrence.php';
require_once PGL_CORE_PATH . 'includes/class-cpt-meta.php';

function pgl_core_init() {
	Pgl_Post_Types::init();
	Pgl_Taxonomies::init();
	Pgl_ACF_Fields::init();
	Pgl_CPT_Meta::init();
}
add_action( 'plugins_loaded', 'pgl_core_init' );

function pgl_core_activate() {
	Pgl_Post_Types::register_post_types();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'pgl_core_activate' );

function pgl_core_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'pgl_core_deactivate' );
