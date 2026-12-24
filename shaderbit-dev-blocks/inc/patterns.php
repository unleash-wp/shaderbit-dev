<?php
/**
 * Registers the patterns in patterns/. A new file needs a line in uwp_shaderbit_pattern_names().
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function uwp_shaderbit_register_patterns(): void {
	register_block_pattern_category( 'uwp-shaderbit-sections', array( 'label' => __( 'Shaderbit sections', 'shaderbit-dev-blocks' ) ) );
	register_block_pattern_category( 'uwp-shaderbit-pages', array( 'label' => __( 'Shaderbit pages', 'shaderbit-dev-blocks' ) ) );

	foreach ( uwp_shaderbit_pattern_names() as $name => list( $title, $description ) ) {
		$is_page = str_starts_with( $name, 'page-' );
		register_block_pattern(
			"uwp-shaderbit/$name",
			array(
				'title'         => $title,
				'description'   => $description,
				'categories'    => array( $is_page ? 'uwp-shaderbit-pages' : 'uwp-shaderbit-sections' ),
				'viewportWidth' => 1440,
				'filePath'      => dirname( __DIR__ ) . "/patterns/$name.php", // Read only when the pattern is used.
			) + ( $is_page ? array(
				'blockTypes' => array( 'core/post-content' ),
				'postTypes'  => array( 'page' ),
			) : array() )
		);
	}
}
add_action( 'init', 'uwp_shaderbit_register_patterns' );

/**
 * Title and description of every file in patterns/. They are here because translation tools read the head of a pattern only in themes.
 *
 * @return array<string, string[]>
 */
function uwp_shaderbit_pattern_names(): array {
	return array(
		'contact'       => array( _x( 'Contact', 'Pattern title', 'shaderbit-dev-blocks' ), _x( 'Contact details and the opening status.', 'Pattern description', 'shaderbit-dev-blocks' ) ),
		'cta'           => array( _x( 'Call to action', 'Pattern title', 'shaderbit-dev-blocks' ), _x( 'A large invitation with the inquiry button.', 'Pattern description', 'shaderbit-dev-blocks' ) ),
		'faq'           => array( _x( 'Questions and answers', 'Pattern title', 'shaderbit-dev-blocks' ), _x( 'A heading with three questions.', 'Pattern description', 'shaderbit-dev-blocks' ) ),
		'gallery'       => array( _x( 'Gallery', 'Pattern title', 'shaderbit-dev-blocks' ), _x( 'One large picture and smaller ones around it. A click shows them large, one after the other.', 'Pattern description', 'shaderbit-dev-blocks' ) ),
		'hero'          => array( _x( 'Hero', 'Pattern title', 'shaderbit-dev-blocks' ), _x( 'A large statement over a picture.', 'Pattern description', 'shaderbit-dev-blocks' ) ),
		'page-about'    => array( _x( 'About page', 'Pattern title', 'shaderbit-dev-blocks' ), _x( 'Text, team and a quote.', 'Pattern description', 'shaderbit-dev-blocks' ) ),
		'page-contact'  => array( _x( 'Contact page', 'Pattern title', 'shaderbit-dev-blocks' ), _x( 'Contact details and questions.', 'Pattern description', 'shaderbit-dev-blocks' ) ),
		'page-home'     => array( _x( 'Start page', 'Pattern title', 'shaderbit-dev-blocks' ), _x( 'Hero, text, projects, services, quote and a call to action.', 'Pattern description', 'shaderbit-dev-blocks' ) ),
		'page-services' => array( _x( 'Services page', 'Pattern title', 'shaderbit-dev-blocks' ), _x( 'Services, questions and a call to action.', 'Pattern description', 'shaderbit-dev-blocks' ) ),
		'quote'         => array( _x( 'Client quote', 'Pattern title', 'shaderbit-dev-blocks' ), _x( 'One sentence from a client on the brand color.', 'Pattern description', 'shaderbit-dev-blocks' ) ),
		'services'      => array( _x( 'Services', 'Pattern title', 'shaderbit-dev-blocks' ), _x( 'A heading with three services as rows.', 'Pattern description', 'shaderbit-dev-blocks' ) ),
		'statement'     => array( _x( 'Text with pictures', 'Pattern title', 'shaderbit-dev-blocks' ), _x( 'A heading, a text and up to three pictures.', 'Pattern description', 'shaderbit-dev-blocks' ) ),
		'team'          => array( _x( 'Team', 'Pattern title', 'shaderbit-dev-blocks' ), _x( 'A heading with three people.', 'Pattern description', 'shaderbit-dev-blocks' ) ),
		'work'          => array( _x( 'Recent work', 'Pattern title', 'shaderbit-dev-blocks' ), _x( 'Four projects with large pictures.', 'Pattern description', 'shaderbit-dev-blocks' ) ),
	);
}
