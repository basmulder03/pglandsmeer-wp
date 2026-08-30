<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Pgl_Taxonomies {

	public static function init() {
		add_action( 'init', array( __CLASS__, 'register_taxonomies' ) );
		add_action( 'init', array( __CLASS__, 'register_default_terms' ), 20 );
	}

	public static function register_taxonomies() {
		register_taxonomy(
			'pgl_documentcategorie',
			'pgl_document',
			array(
				'labels'       => array(
					'name'          => __( 'Documentcategorieën', 'pglandsmeer-core' ),
					'singular_name' => __( 'Documentcategorie', 'pglandsmeer-core' ),
				),
				'hierarchical' => true,
				'public'       => true,
				'show_in_rest' => true,
				'rewrite'      => array( 'slug' => 'documentcategorie' ),
			)
		);
	}

	public static function register_default_terms() {
		$defaults = array(
			'wegwijzer' => __( 'Wegwijzer', 'pglandsmeer-core' ),
			'liturgie'  => __( 'Liturgie', 'pglandsmeer-core' ),
			'anbi'      => __( 'ANBI', 'pglandsmeer-core' ),
			'beleid'    => __( 'Beleid/Gedragscode', 'pglandsmeer-core' ),
		);

		foreach ( $defaults as $slug => $name ) {
			if ( ! term_exists( $slug, 'pgl_documentcategorie' ) ) {
				wp_insert_term( $name, 'pgl_documentcategorie', array( 'slug' => $slug ) );
			}
		}
	}
}
