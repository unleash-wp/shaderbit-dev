<?php
/**
 * Short forms for the fields of projects and company details.
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function uwp_shaderbit_tab( string $label ): array {
	return array(
		'type'  => 'tab',
		'label' => $label,
	);
}

/**
 * Shows a field only while another field has a value, or one exact value.
 */
function uwp_shaderbit_when( string $field, ?string $value = null ): array {
	return array(
		array(
			null === $value
				? array(
					'field'    => $field,
					'operator' => '!=empty',
				)
				: array(
					'field'    => $field,
					'operator' => '==',
					'value'    => $value,
				),
		),
	);
}
