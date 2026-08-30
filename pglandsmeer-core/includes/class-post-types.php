<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Pgl_Post_Types {
	public static function init() {
		add_action( 'init', array( __CLASS__, 'register_post_types' ) );
	}

	public static function register_post_types() {
		// Post types added in Task 3.
	}
}
