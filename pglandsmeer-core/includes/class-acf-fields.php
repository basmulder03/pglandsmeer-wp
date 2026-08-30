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
	}
}
