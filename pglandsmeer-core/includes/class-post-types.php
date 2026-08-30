<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Pgl_Post_Types {

	public static function init() {
		add_action( 'init', array( __CLASS__, 'register_post_types' ) );
	}

	public static function register_post_types() {
		register_post_type(
			'pgl_activiteit',
			array(
				'labels'        => array(
					'name'         => __( 'Activiteiten', 'pglandsmeer-core' ),
					'singular_name' => __( 'Activiteit', 'pglandsmeer-core' ),
					'add_new_item' => __( 'Nieuwe activiteit toevoegen', 'pglandsmeer-core' ),
					'edit_item'    => __( 'Activiteit bewerken', 'pglandsmeer-core' ),
					'all_items'    => __( 'Activiteiten', 'pglandsmeer-core' ),
					'menu_name'    => __( 'Activiteiten', 'pglandsmeer-core' ),
				),
				'public'        => true,
				'has_archive'   => true,
				'show_in_rest'  => true,
				'menu_icon'     => 'dashicons-calendar-alt',
				'rewrite'       => array( 'slug' => 'activiteiten' ),
				'supports'      => array( 'title', 'editor', 'thumbnail' ),
				'menu_position' => 20,
			)
		);

		register_post_type(
			'pgl_document',
			array(
				'labels'        => array(
					'name'         => __( 'Documenten', 'pglandsmeer-core' ),
					'singular_name' => __( 'Document', 'pglandsmeer-core' ),
					'add_new_item' => __( 'Nieuw document toevoegen', 'pglandsmeer-core' ),
					'edit_item'    => __( 'Document bewerken', 'pglandsmeer-core' ),
					'all_items'    => __( 'Documenten', 'pglandsmeer-core' ),
					'menu_name'    => __( 'Documenten', 'pglandsmeer-core' ),
				),
				'public'        => true,
				'has_archive'   => true,
				'show_in_rest'  => true,
				'menu_icon'     => 'dashicons-media-document',
				'rewrite'       => array( 'slug' => 'documenten' ),
				'supports'      => array( 'title', 'thumbnail' ),
				'menu_position' => 21,
			)
		);

		register_post_type(
			'pgl_staf',
			array(
				'labels'        => array(
					'name'         => __( 'Staf/Contactpersonen', 'pglandsmeer-core' ),
					'singular_name' => __( 'Contactpersoon', 'pglandsmeer-core' ),
					'add_new_item' => __( 'Nieuwe contactpersoon toevoegen', 'pglandsmeer-core' ),
					'edit_item'    => __( 'Contactpersoon bewerken', 'pglandsmeer-core' ),
					'all_items'    => __( 'Staf/Contactpersonen', 'pglandsmeer-core' ),
					'menu_name'    => __( 'Staf', 'pglandsmeer-core' ),
				),
				'public'        => true,
				'has_archive'   => true,
				'show_in_rest'  => true,
				'menu_icon'     => 'dashicons-groups',
				'rewrite'       => array( 'slug' => 'staf' ),
				'supports'      => array( 'title', 'thumbnail', 'page-attributes' ),
				'menu_position' => 22,
			)
		);

		register_post_type(
			'pgl_anbi_gegevens',
			array(
				'labels'        => array(
					'name'         => __( 'ANBI gegevens', 'pglandsmeer-core' ),
					'singular_name' => __( 'ANBI gegevens', 'pglandsmeer-core' ),
					'add_new_item' => __( 'ANBI gegevens toevoegen', 'pglandsmeer-core' ),
					'edit_item'    => __( 'ANBI gegevens bewerken', 'pglandsmeer-core' ),
					'all_items'    => __( 'ANBI gegevens', 'pglandsmeer-core' ),
					'menu_name'    => __( 'ANBI gegevens', 'pglandsmeer-core' ),
				),
				'public'        => false,
				'show_ui'       => true,
				'has_archive'   => false,
				'publicly_queryable' => false,
				'show_in_rest'  => true,
				'menu_icon'     => 'dashicons-media-spreadsheet',
				'supports'      => array( 'title' ),
				'menu_position' => 23,
			)
		);

		register_post_type(
			'pgl_bestuurslid',
			array(
				'labels'        => array(
					'name'         => __( 'Bestuursleden', 'pglandsmeer-core' ),
					'singular_name' => __( 'Bestuurslid', 'pglandsmeer-core' ),
					'add_new_item' => __( 'Nieuw bestuurslid toevoegen', 'pglandsmeer-core' ),
					'edit_item'    => __( 'Bestuurslid bewerken', 'pglandsmeer-core' ),
					'all_items'    => __( 'Bestuursleden', 'pglandsmeer-core' ),
					'menu_name'    => __( 'Bestuursleden', 'pglandsmeer-core' ),
				),
				'public'        => false,
				'show_ui'       => true,
				'has_archive'   => false,
				'publicly_queryable' => false,
				'show_in_rest'  => true,
				'menu_icon'     => 'dashicons-businessperson',
				'supports'      => array( 'title' ),
				'menu_position' => 24,
			)
		);
	}
}
