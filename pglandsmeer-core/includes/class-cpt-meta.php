<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Small render helpers for CPT/ACF data, used from static block-theme templates
 * (which can't call PHP/ACF functions directly) via shortcodes.
 */
class Pgl_CPT_Meta {

	public static function init() {
		add_shortcode( 'pglandsmeer_staf_meta', array( __CLASS__, 'render_staf_meta' ) );
		add_shortcode( 'pglandsmeer_activiteit_datum', array( __CLASS__, 'render_activiteit_datum' ) );
		add_shortcode( 'pglandsmeer_anbi_gegevens', array( __CLASS__, 'render_anbi_gegevens' ) );
		add_shortcode( 'pglandsmeer_bestuur_lijst', array( __CLASS__, 'render_bestuur_lijst' ) );
		add_filter( 'render_block_core/shortcode', array( __CLASS__, 'fix_shortcode_block_autop' ), 10, 2 );

		// Genuine dynamic blocks (server-only glue, never inserted via the editor UI —
		// referenced directly from archive template markup) for the two archive Query
		// Loops. Unlike the shortcode forms above (still needed for the single templates),
		// these render via their render_callback during do_blocks()'s per-post Post
		// Template iteration, with correct per-post context — a literal [shortcode]
		// string can't, because get_the_block_template_html() expands shortcodes in the
		// raw template string once, before the Query Loop ever repeats its card markup.
		register_block_type( 'pglandsmeer/activiteit-datum', array( 'render_callback' => array( __CLASS__, 'render_activiteit_datum' ) ) );
		register_block_type( 'pglandsmeer/staf-meta', array( 'render_callback' => array( __CLASS__, 'render_staf_meta' ) ) );
	}

	/**
	 * Core's `core/shortcode` block render callback (wp-includes/blocks/shortcode.php)
	 * runs the raw block text through wpautop() before the shortcode is ever expanded.
	 * That mangles the multi-line HTML these shortcodes output (stray <p>/<br> tags
	 * spliced into divs/spans/anchors), breaking layout. Bypass wpautop for the
	 * Shortcode block entirely and expand straight from its raw source instead — safe
	 * site-wide since every Shortcode block on this site is one of ours.
	 */
	public static function fix_shortcode_block_autop( $block_content, $block ) {
		return do_shortcode( trim( $block['innerHTML'] ) );
	}

	public static function render_staf_meta() {
		// Deliberately not is_singular() — this shortcode is also used inside the
		// Staf archive's Query Loop (Task 13), where the current post is a pgl_staf
		// but the main query isn't singular.
		if ( 'pgl_staf' !== get_post_type() ) {
			return '';
		}

		$id      = get_the_ID();
		$rol     = function_exists( 'get_field' ) ? get_field( 'rol', $id ) : '';
		$email   = function_exists( 'get_field' ) ? get_field( 'email', $id ) : '';
		$telefoon = function_exists( 'get_field' ) ? get_field( 'telefoon', $id ) : '';

		$html = '';
		if ( $rol ) {
			$html .= '<p class="pgl-meta-rol">' . esc_html( $rol ) . '</p>';
		}
		if ( $email ) {
			$html .= '<p><a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a></p>';
		}
		if ( $telefoon ) {
			$html .= '<p>' . esc_html( $telefoon ) . '</p>';
		}

		return $html;
	}

	public static function render_activiteit_datum() {
		// Deliberately not is_singular() — this shortcode is also used inside the
		// Activiteiten archive's Query Loop (Task 13), where the current post is a
		// pgl_activiteit but the main query isn't singular.
		if ( 'pgl_activiteit' !== get_post_type() ) {
			return '';
		}

		$id        = get_the_ID();
		$datum_tijd = function_exists( 'get_field' ) ? get_field( 'datum_tijd', $id ) : '';
		$herhaling  = function_exists( 'get_field' ) ? get_field( 'herhaling', $id ) : '';
		$locatie    = function_exists( 'get_field' ) ? get_field( 'locatie', $id ) : '';

		if ( ! $datum_tijd ) {
			return '';
		}

		$stored = new DateTimeImmutable( $datum_tijd );
		$next   = Pgl_Activiteiten_Recurrence::next_occurrence( $stored, (string) $herhaling, new DateTimeImmutable( 'now' ) );

		$html = '<p class="pgl-meta-datum">' . esc_html( wp_date( 'l j F Y, H:i', $next->getTimestamp() ) ) . '</p>';
		if ( $locatie ) {
			$html .= '<p class="pgl-meta-locatie">' . esc_html( $locatie ) . '</p>';
		}

		return $html;
	}

	public static function render_anbi_gegevens( $atts ) {
		$atts = shortcode_atts( array( 'type' => 'kerk' ), $atts, 'pglandsmeer_anbi_gegevens' );

		$posts = get_posts(
			array(
				'post_type'   => 'pgl_anbi_gegevens',
				'meta_key'    => 'anbi_type',
				'meta_value'  => $atts['type'],
				'numberposts' => 1,
			)
		);

		if ( empty( $posts ) || ! function_exists( 'get_field' ) ) {
			return '';
		}

		$id                     = $posts[0]->ID;
		$rsin                   = get_field( 'rsin', $id );
		$kvk                    = get_field( 'kvk', $id );
		$beleidsplan            = get_field( 'beleidsplan', $id );
		$financieel_jaarverslag = get_field( 'financieel_jaarverslag', $id );

		$html = '<dl class="pgl-anbi-gegevens">';
		if ( $rsin ) {
			$html .= '<dt>RSIN</dt><dd>' . esc_html( $rsin ) . '</dd>';
		}
		if ( $kvk ) {
			$html .= '<dt>KvK-nummer</dt><dd>' . esc_html( $kvk ) . '</dd>';
		}
		if ( $beleidsplan && ! empty( $beleidsplan['url'] ) ) {
			$html .= '<dt>Beleidsplan</dt><dd><a href="' . esc_url( $beleidsplan['url'] ) . '">' . esc_html( $beleidsplan['title'] ?: 'Bekijk beleidsplan' ) . '</a></dd>';
		}
		if ( $financieel_jaarverslag && ! empty( $financieel_jaarverslag['url'] ) ) {
			$html .= '<dt>Financieel jaarverslag</dt><dd><a href="' . esc_url( $financieel_jaarverslag['url'] ) . '">' . esc_html__( 'Download PDF', 'pglandsmeer-core' ) . '</a></dd>';
		}
		$html .= '</dl>';

		return $html;
	}

	public static function render_bestuur_lijst( $atts ) {
		$atts = shortcode_atts( array( 'type' => 'kerkenraad' ), $atts, 'pglandsmeer_bestuur_lijst' );

		$posts = get_posts(
			array(
				'post_type'   => 'pgl_bestuurslid',
				'meta_key'    => 'type',
				'meta_value'  => $atts['type'],
				'numberposts' => -1,
				'orderby'     => 'title',
				'order'       => 'ASC',
			)
		);

		if ( empty( $posts ) || ! function_exists( 'get_field' ) ) {
			return '';
		}

		$html = '<ul class="pgl-bestuur-lijst">';
		foreach ( $posts as $post ) {
			$rol   = get_field( 'rol', $post->ID );
			$html .= '<li><strong>' . esc_html( $post->post_title ) . '</strong>';
			if ( $rol ) {
				$html .= ' — ' . esc_html( $rol );
			}
			$html .= '</li>';
		}
		$html .= '</ul>';

		return $html;
	}
}
