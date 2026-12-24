<?php
/**
 * Output of the block "Project list".
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'uwp_shaderbit_projects' ) ) {
	return; // The projects come from the plugin Shaderbit Blocks.
}

$heading = trim( $attributes['title'] ?? '' );
$layout  = $attributes['layout'] ?? 'pictures';
$source  = $attributes['source'] ?? 'latest';
$filter  = 'archive' === $source && ! empty( $attributes['filter'] ) ? uwp_shaderbit_service_links() : array();
// As they are stored: WordPress drops a whole choice when one project or service in it is gone.
$stored = $block->parsed_block['attrs'] ?? array();
$posts  = uwp_shaderbit_projects(
	array(
		'picked'  => array_filter( (array) ( $stored['picked'] ?? array() ), 'is_scalar' ),
		'service' => is_string( $stored['service'] ?? null ) ? $stored['service'] : '',
	) + $attributes
);
if ( ! $posts ) {
	return;
}
_prime_post_caches( array_filter( array_map( 'get_post_thumbnail_id', $posts ) ), false );
$pages   = 'archive' === $source ? uwp_shaderbit_project_pages() : '';
$level   = '' === $heading ? 'h2' : 'h3';
$wrapper = array( 'class' => "uwp-section wp-block-uwp-shaderbit-project-list--$layout" );
if ( $filter || $pages ) {
	$wrapper += array(
		'data-wp-interactive'       => 'uwp-shaderbit/project-list',
		'data-wp-router-region'     => wp_unique_prefixed_id( 'uwp-shaderbit-project-list-' ),
		'data-wp-class--is-loading' => 'state.isLoading',
		'data-wp-bind--aria-busy'   => 'state.isLoading',
	);
}
?>
<section <?php echo get_block_wrapper_attributes( $wrapper ); ?>>
	<div class="wp-block-uwp-shaderbit-project-list__inner">
		<?php echo uwp_shaderbit_tag( 'h2', 'uwp-title uwp-title--section uwp-reveal', $heading ); ?>
		<?php if ( $filter ) : ?>
			<nav class="wp-block-uwp-shaderbit-project-list__filter" aria-label="<?php esc_attr_e( 'Projects by service', 'shaderbit-dev-blocks' ); ?>">
				<?php foreach ( $filter as $link ) : ?>
					<a class="wp-element-button uwp-button uwp-button--outline uwp-button--small" href="<?php echo esc_url( $link['url'] ); ?>"<?php echo $link['current'] ? ' aria-current="page"' : ''; ?> data-wp-on--click="actions.show" data-wp-on--mouseenter="callbacks.prefetch"><?php echo esc_html( $link['label'] ); ?></a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>
		<ul class="wp-block-uwp-shaderbit-project-list__items uwp-list">
			<?php foreach ( $posts as $index => $project_post ) : ?>
				<?php
				$project = uwp_shaderbit_project( $project_post );
				// In the archive the first photo is the largest thing on the first screen, so nothing of its tile waits or fades.
				$is_lead = 'archive' === $source && 0 === $index;
				$image   = uwp_shaderbit_image(
					$project['image'],
					'rows' === $layout ? '(min-width: 48rem) 20vw, 40vw' : '(min-width: 48rem) 55vw, calc(100vw - 3rem)',
					array(
						'class' => 'uwp-media__image',
						'alt'   => '',
					) + ( $is_lead ? uwp_shaderbit_first_image( $project['image'] ) : array() )
				);
				?>
				<li class="wp-block-uwp-shaderbit-project-list__item uwp-tile<?php echo ( $is_lead ? '' : ' uwp-reveal' ) . ( 'rows' === $layout ? ' uwp-line uwp-line--sweep fills' : '' ); ?>">
					<div class="wp-block-uwp-shaderbit-project-list__picture uwp-media" style="<?php echo esc_attr( "--uwp-shaderbit-shared:uwp-shaderbit-project-{$project['id']}" ); ?>"><?php echo $image . uwp_shaderbit_credit( $project['image'], true ); ?></div>
					<div class="wp-block-uwp-shaderbit-project-list__caption<?php echo $is_lead ? '' : ' uwp-reveal'; ?>">
						<<?php echo $level; ?> class="uwp-title uwp-title--<?php echo 'rows' === $layout ? 'part' : 'card'; ?>"><a class="uwp-tile__link" href="<?php echo esc_url( $project['url'] ); ?>"><?php echo esc_html( $project['title'] ); ?></a></<?php echo $level; ?>>
						<?php echo uwp_shaderbit_tag( 'p', 'uwp-text uwp-text--medium uwp-text--quiet', implode( ', ', array_filter( array( '' === $project['kind'] ? $project['service'] : $project['kind'], $project['place'], $project['year'] ) ) ) ); ?>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
		<?php if ( $pages ) : ?>
			<nav class="wp-block-uwp-shaderbit-project-list__pages" aria-label="<?php esc_attr_e( 'Pages of the project list', 'shaderbit-dev-blocks' ); ?>"><?php echo $pages; ?></nav>
		<?php endif; ?>
		<?php if ( ! empty( $attributes['link']['url'] ) ) : ?>
			<div class="wp-block-uwp-shaderbit-project-list__more uwp-reveal"><?php echo uwp_shaderbit_button( $attributes['link'], 'outline', 'forward' ); ?></div>
		<?php endif; ?>
	</div>
</section>
