<?php
/**
 * Output of the block "Project opening".
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'uwp_shaderbit_project' ) ) {
	return; // The data comes from the plugin Shaderbit Blocks.
}

$project_post = get_post( (int) ( $block->context['postId'] ?? 0 ) );
if ( ! $project_post || 'uwp_project' !== $project_post->post_type ) {
	echo uwp_shaderbit_empty_note( __( 'The opening of a project shows here, on the page of that project.', 'shaderbit-dev-blocks' ) );
	return;
}
$project = uwp_shaderbit_project( $project_post );
$facts   = array_filter(
	array(
		__( 'Place', 'shaderbit-dev-blocks' )    => $project['place'],
		__( 'Building', 'shaderbit-dev-blocks' ) => $project['kind'],
		__( 'Area', 'shaderbit-dev-blocks' )     => $project['area'],
		__( 'Client', 'shaderbit-dev-blocks' )   => $project['client'],
		__( 'Service', 'shaderbit-dev-blocks' )  => $project['service'],
		__( 'Year', 'shaderbit-dev-blocks' )     => $project['year'],
		__( 'Status', 'shaderbit-dev-blocks' )   => $project['status'],
		__( 'Handover', 'shaderbit-dev-blocks' ) => $project['opens'],
	)
);
$facts   = array_map( 'esc_html', $facts );
if ( '' !== $project['service'] ) {
	$services = array_map( static fn( WP_Term $term ): string => uwp_shaderbit_anchor( (string) get_term_link( $term ), $term->name, 'uwp-link' ), get_the_terms( $project['id'], 'uwp_service' ) );

	$facts[ __( 'Service', 'shaderbit-dev-blocks' ) ] = implode( ', ', $services );
}
$image = uwp_shaderbit_image(
	$project['image'],
	'(min-width: 48rem) 100vw, 190vw',
	uwp_shaderbit_first_image( $project['image'] ) + array(
		'class' => 'uwp-media__image',
	)
);
$link  = uwp_shaderbit_anchor( $project['link'], '' === $project['link_label'] ? __( 'Visit the project', 'shaderbit-dev-blocks' ) : $project['link_label'], 'uwp-link' );
?>
<header <?php echo get_block_wrapper_attributes( array( 'class' => 'uwp-ground' ) + array_filter( array( 'style' => $project['style'] ) ) ); ?>>
	<div class="wp-block-uwp-shaderbit-project-intro__inner">
		<?php echo do_blocks( '<!-- wp:breadcrumbs {"separator":"›"} /-->' ); ?>
		<h1 class="uwp-title uwp-title--display"><?php echo esc_html( $project['title'] ); ?></h1>
		<?php echo uwp_shaderbit_tag( 'p', 'wp-block-uwp-shaderbit-project-intro__summary uwp-text uwp-text--lead', $project['summary'] ); ?>
		<?php if ( $facts || '' !== $link ) : ?>
			<div class="wp-block-uwp-shaderbit-project-intro__details">
				<?php if ( $facts ) : ?>
					<dl class="wp-block-uwp-shaderbit-project-intro__facts uwp-line">
						<?php foreach ( $facts as $label => $value ) : ?>
							<div class="wp-block-uwp-shaderbit-project-intro__fact uwp-line uwp-text uwp-text--small">
								<dt><?php echo esc_html( $label ); ?></dt>
								<dd class="uwp-text uwp-text--strong"><?php echo $value; ?></dd>
							</div>
						<?php endforeach; ?>
					</dl>
				<?php endif; ?>
				<?php echo $link; ?>
			</div>
		<?php endif; ?>
	</div>
	<?php if ( '' !== $image ) : ?>
		<div class="wp-block-uwp-shaderbit-project-intro__media uwp-media uwp-media--drift uwp-media--grow<?php echo esc_attr( uwp_shaderbit_focus_class( $project_post->ID ) ); ?>" style="<?php echo esc_attr( "view-transition-name:uwp-shaderbit-project-{$project['id']}" ); ?>"><?php echo $image . uwp_shaderbit_credit( $project['image'] ); ?></div>
	<?php endif; ?>
</header>
