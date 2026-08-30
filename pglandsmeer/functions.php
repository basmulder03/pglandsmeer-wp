<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function pglandsmeer_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support(
		'custom-logo',
		array(
			'width'       => 550,
			'height'      => 130,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);

	// Without this, 'editor-styles' declares nothing to load: the block/site editor
	// canvas falls back to unstyled block markup.
	add_editor_style( 'assets/css/theme.css' );

	add_image_size( 'pgl-staf-portret', 400, 400, true );
	add_image_size( 'pgl-card', 640, 480, true );
}
add_action( 'after_setup_theme', 'pglandsmeer_setup' );

function pglandsmeer_assets() {
	$version = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'pglandsmeer-style', get_stylesheet_uri(), array(), $version );
	wp_enqueue_style( 'pglandsmeer-theme', get_theme_file_uri( 'assets/css/theme.css' ), array( 'pglandsmeer-style' ), $version );
}
add_action( 'wp_enqueue_scripts', 'pglandsmeer_assets' );
