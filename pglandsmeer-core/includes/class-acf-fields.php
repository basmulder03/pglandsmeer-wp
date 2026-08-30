<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Field groups are registered in code (not the ACF UI) so they live in version control
 * alongside the rest of the plugin. Requires the free Advanced Custom Fields plugin.
 */
class Pgl_ACF_Fields {

	public static function init() {
		add_action( 'acf/include_fields', array( __CLASS__, 'register_fields' ) );
	}

	public static function register_fields() {
		if ( ! function_exists( 'acf_add_local_field_group' ) ) {
			return;
		}

		acf_add_local_field_group(
			array(
				'key'      => 'group_pgl_activiteit',
				'title'    => 'Activiteit details',
				'fields'   => array(
					array(
						'key'            => 'field_pgl_datum_tijd',
						'label'          => 'Datum & tijd',
						'name'           => 'datum_tijd',
						'type'           => 'date_time_picker',
						'display_format' => 'd-m-Y H:i',
						'return_format'  => 'Y-m-d H:i:s',
						'required'       => 1,
					),
					array(
						'key'   => 'field_pgl_locatie',
						'label' => 'Locatie',
						'name'  => 'locatie',
						'type'  => 'text',
						'default_value' => 'Het Kruispunt',
					),
					array(
						'key'          => 'field_pgl_herhaling',
						'label'        => 'Herhaling',
						'name'         => 'herhaling',
						'type'         => 'select',
						'choices'      => array(
							''         => 'Geen (eenmalig)',
							'wekelijks' => 'Wekelijks',
						),
						'default_value' => '',
						'allow_null'   => 0,
						'instructions' => 'Bij "Wekelijks" wordt de eerstvolgende datum automatisch berekend vanaf de hierboven ingevulde datum.',
					),
				),
				'location' => array(
					array(
						array(
							'param'    => 'post_type',
							'operator' => '==',
							'value'    => 'pgl_activiteit',
						),
					),
				),
				'show_in_rest' => 1,
			)
		);

		acf_add_local_field_group(
			array(
				'key'      => 'group_pgl_document',
				'title'    => 'Document details',
				'fields'   => array(
					array(
						'key'          => 'field_pgl_bestand',
						'label'        => 'Bestand (PDF)',
						'name'         => 'bestand',
						'type'         => 'file',
						'return_format' => 'array',
						'mime_types'   => 'pdf',
						'required'     => 1,
					),
					array(
						'key'          => 'field_pgl_jaar',
						'label'        => 'Jaar',
						'name'         => 'jaar',
						'type'         => 'number',
						'instructions' => 'Voor Wegwijzer-edities: het jaartal van deze editie (bijv. 2025).',
					),
					array(
						'key'          => 'field_pgl_editienummer',
						'label'        => 'Editienummer',
						'name'         => 'editienummer',
						'type'         => 'number',
						'instructions' => 'Voor Wegwijzer-edities: het volgnummer binnen het jaar (bijv. 3). Bestandsnaam-conventie: wegwijzer_<jaar><editienummer>.pdf',
					),
				),
				'location' => array(
					array(
						array(
							'param'    => 'post_type',
							'operator' => '==',
							'value'    => 'pgl_document',
						),
					),
				),
				'show_in_rest' => 1,
			)
		);

		acf_add_local_field_group(
			array(
				'key'      => 'group_pgl_staf',
				'title'    => 'Contactpersoon details',
				'fields'   => array(
					array(
						'key'   => 'field_pgl_rol',
						'label' => 'Rol / functie',
						'name'  => 'rol',
						'type'  => 'text',
					),
					array(
						'key'   => 'field_pgl_email',
						'label' => 'E-mailadres',
						'name'  => 'email',
						'type'  => 'email',
					),
					array(
						'key'   => 'field_pgl_telefoon',
						'label' => 'Telefoonnummer',
						'name'  => 'telefoon',
						'type'  => 'text',
					),
				),
				'location' => array(
					array(
						array(
							'param'    => 'post_type',
							'operator' => '==',
							'value'    => 'pgl_staf',
						),
					),
				),
				'show_in_rest' => 1,
			)
		);
	}
}
