<?php
/**
 * The admin page "Company details": facts about the company that many pages show.
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function uwp_shaderbit_register_details(): void {
	if ( ! defined( 'EASY_FIELDS_VERSION' ) ) {
		return;
	}
	easy_fields_register_options_page(
		array(
			'menu_slug'  => 'uwp-shaderbit',
			'page_title' => __( 'Company details', 'shaderbit-dev-blocks' ),
			'post_id'    => 'uwp_shaderbit',
			'icon_url'   => 'dashicons-building',
			'position'   => 21,
		)
	);
	easy_fields_register_options_fields( 'uwp-shaderbit', uwp_shaderbit_detail_fields() );
}
add_action( 'init', 'uwp_shaderbit_register_details' );

function uwp_shaderbit_detail_fields(): array {
	return array(
		'tab_contact'     => uwp_shaderbit_tab( __( 'Contact', 'shaderbit-dev-blocks' ) ),
		'claim'           => array(
			'type'  => 'textarea',
			'label' => __( 'One sentence about you', 'shaderbit-dev-blocks' ),
			'help'  => __( 'Search engines and assistants read it as the description of your company.', 'shaderbit-dev-blocks' ),
			'rows'  => 2,
		),
		'email'           => array(
			'type'  => 'email',
			'label' => __( 'Email', 'shaderbit-dev-blocks' ),
		),
		'phone'           => array(
			'type'  => 'tel',
			'label' => __( 'Phone', 'shaderbit-dev-blocks' ),
		),
		'address'         => array(
			'type'  => 'textarea',
			'label' => __( 'Address', 'shaderbit-dev-blocks' ),
			'rows'  => 3,
		),

		'tab_inquiry'     => uwp_shaderbit_tab( __( 'Inquiries', 'shaderbit-dev-blocks' ) ),
		'inquiry_by'      => array(
			'type'    => 'button_group',
			'label'   => __( 'People reach you by', 'shaderbit-dev-blocks' ),
			'help'    => __( 'Decides what every inquiry button on the site does.', 'shaderbit-dev-blocks' ),
			'choices' => array(
				'link'  => __( 'Page', 'shaderbit-dev-blocks' ),
				'email' => __( 'Email', 'shaderbit-dev-blocks' ),
				'phone' => __( 'Phone', 'shaderbit-dev-blocks' ),
			),
			'default' => 'link',
		),
		'inquiry_link'    => array(
			'type'       => 'link',
			'label'      => __( 'Page for inquiries', 'shaderbit-dev-blocks' ),
			'help'       => __( 'For example your contact page or a booking service.', 'shaderbit-dev-blocks' ),
			'conditions' => uwp_shaderbit_when( 'inquiry_by', 'link' ),
		),
		'inquiry_subject' => array(
			'type'       => 'string',
			'label'      => __( 'Subject of the email', 'shaderbit-dev-blocks' ),
			'help'       => __( 'Filled in for the visitor. The email goes to the address under Contact.', 'shaderbit-dev-blocks' ),
			'conditions' => uwp_shaderbit_when( 'inquiry_by', 'email' ),
		),
		'inquiry_phone'   => array(
			'type'       => 'message',
			'label'      => __( 'Phone number', 'shaderbit-dev-blocks' ),
			'message'    => __( 'The button calls the number under Contact.', 'shaderbit-dev-blocks' ),
			'conditions' => uwp_shaderbit_when( 'inquiry_by', 'phone' ),
		),
		'inquiry_label'   => array(
			'type'  => 'string',
			'label' => __( 'Text on the button', 'shaderbit-dev-blocks' ),
			'help'  => __( 'Leave empty for "Start a project".', 'shaderbit-dev-blocks' ),
		),

		'tab_hours'       => uwp_shaderbit_tab( __( 'Hours', 'shaderbit-dev-blocks' ) ),
		'open_days'       => array(
			'type'    => 'checkbox',
			'label'   => __( 'Days you can be reached', 'shaderbit-dev-blocks' ),
			'choices' => uwp_shaderbit_days(),
			'layout'  => 'horizontal',
		),
		'opens'           => array(
			'type'       => 'time_picker',
			'label'      => __( 'From', 'shaderbit-dev-blocks' ),
			'conditions' => uwp_shaderbit_when( 'open_days' ),
		),
		'closes'          => array(
			'type'       => 'time_picker',
			'label'      => __( 'Until', 'shaderbit-dev-blocks' ),
			'conditions' => uwp_shaderbit_when( 'open_days' ),
		),
		'away'            => array(
			'type'    => 'true_false',
			'label'   => __( 'Closed for a while', 'shaderbit-dev-blocks' ),
			'message' => __( 'Show that you are away', 'shaderbit-dev-blocks' ),
		),
		'away_until'      => array(
			'type'       => 'date_picker',
			'label'      => __( 'Back on', 'shaderbit-dev-blocks' ),
			'help'       => __( 'From this day on the normal hours show again.', 'shaderbit-dev-blocks' ),
			'conditions' => uwp_shaderbit_when( 'away', '1' ),
		),

		'tab_notice'      => uwp_shaderbit_tab( __( 'Notice', 'shaderbit-dev-blocks' ) ),
		'notice_show'     => array(
			'type'    => 'true_false',
			'label'   => __( 'Notice above the header', 'shaderbit-dev-blocks' ),
			'message' => __( 'Show a line on every page', 'shaderbit-dev-blocks' ),
		),
		'notice_text'     => array(
			'type'       => 'string',
			'label'      => __( 'Text', 'shaderbit-dev-blocks' ),
			'conditions' => uwp_shaderbit_when( 'notice_show', '1' ),
		),
		'notice_link'     => array(
			'type'       => 'link',
			'label'      => __( 'Link', 'shaderbit-dev-blocks' ),
			'with_title' => true,
			'conditions' => uwp_shaderbit_when( 'notice_show', '1' ),
		),
		'notice_until'    => array(
			'type'       => 'date_picker',
			'label'      => __( 'Show until', 'shaderbit-dev-blocks' ),
			'help'       => __( 'The notice disappears by itself after this day.', 'shaderbit-dev-blocks' ),
			'conditions' => uwp_shaderbit_when( 'notice_show', '1' ),
		),

		'tab_social'      => uwp_shaderbit_tab( __( 'Social links', 'shaderbit-dev-blocks' ) ),
	) + uwp_shaderbit_social_fields();
}

function uwp_shaderbit_social_fields(): array {
	$fields = array();
	foreach ( array(
		'instagram' => 'Instagram',
		'linkedin'  => 'LinkedIn',
		'facebook'  => 'Facebook',
		'youtube'   => 'YouTube',
		'pinterest' => 'Pinterest',
		'behance'   => 'Behance',
		'github'    => 'GitHub',
		'mastodon'  => 'Mastodon',
	) as $name => $label ) {
		$fields[ $name ] = array(
			'type'  => 'url',
			'label' => $label,
		);
	}
	return $fields;
}

/**
 * One detail as text. Read as an option, so it also works without Easy Fields.
 */
function uwp_shaderbit_detail( string $name ): string {
	$value = get_option( "uwp_shaderbit_$name", '' );
	return is_scalar( $value ) ? trim( (string) $value ) : '';
}

/**
 * The notice as markup, '' when it is off or its last day is over.
 */
function uwp_shaderbit_notice(): string {
	$until = uwp_shaderbit_detail( 'notice_until' );
	if ( '1' !== uwp_shaderbit_detail( 'notice_show' ) || ( '' !== $until && $until < wp_date( 'Y-m-d' ) ) ) {
		return '';
	}
	$text = uwp_shaderbit_tag( 'p', 'wp-block-uwp-shaderbit-notice__text uwp-text uwp-text--small uwp-text--balance', uwp_shaderbit_detail( 'notice_text' ) );
	return '' === $text ? '' : $text . uwp_shaderbit_link( (array) get_option( 'uwp_shaderbit_notice_link', array() ), 'uwp-link uwp-text uwp-text--small' );
}

function uwp_shaderbit_phone_url( string $phone ): string {
	$number = (string) preg_replace( '/[^0-9+]/', '', $phone );
	return '' === $number ? '' : 'tel:' . $number;
}

/**
 * Where the inquiry buttons lead, '' when the chosen way has no address yet.
 */
function uwp_shaderbit_inquiry_url(): string {
	switch ( uwp_shaderbit_detail( 'inquiry_by' ) ) {
		case 'phone':
			return uwp_shaderbit_phone_url( uwp_shaderbit_detail( 'phone' ) );
		case 'email':
			$email   = sanitize_email( uwp_shaderbit_detail( 'email' ) );
			$subject = uwp_shaderbit_detail( 'inquiry_subject' );
			return '' === $email ? '' : 'mailto:' . $email . ( '' === $subject ? '' : '?subject=' . rawurlencode( $subject ) );
		default:
			return uwp_shaderbit_detail( 'inquiry_link' );
	}
}

/**
 * The inquiry like the value of a link field.
 *
 * @param mixed $own The link of a block, which goes first when it has an address.
 */
function uwp_shaderbit_inquiry( string $text = '', mixed $own = '' ): array {
	$own = is_array( $own ) ? $own : array( 'url' => $own );
	if ( is_string( $own['url'] ?? null ) && '' !== $own['url'] ) {
		$title = is_string( $own['title'] ?? null ) ? trim( $own['title'] ) : '';
		// WordPress takes a typed address as the text of the link too, and keeps it when the address changes. That is no text for a button.
		$title = preg_match( '~^(?:[a-z]+:|[/#?]|\S+\.[a-z]{2,})\S+$|^[/#?]$|^\S+\.[a-z]{2,}$~i', $title ) || preg_replace( '#^https?://#', '', $title ) === preg_replace( '#^https?://#', '', $own['url'] ) ? '' : $title;
		return array( 'title' => uwp_shaderbit_inquiry( '' === $text ? $title : $text )['title'] ) + $own;
	}
	$label = uwp_shaderbit_detail( 'inquiry_label' );
	$label = '' === $label ? __( 'Start a project', 'shaderbit-dev-blocks' ) : $label;
	return array(
		'url'   => uwp_shaderbit_inquiry_url(),
		'title' => '' === $text ? $label : $text,
	);
}
