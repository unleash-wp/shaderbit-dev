<?php
/**
 * Output of the block "Team".
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$people = array();
foreach ( $block->inner_blocks as $person ) {
	$people[] = $person->render();
}
$people = array_filter( $people );
if ( ! $people ) {
	return;
}
$title = trim( $attributes['title'] ?? '' );
$label = '' === $title ? __( 'Team', 'shaderbit-dev-blocks' ) : wp_strip_all_tags( $title );
$start = array(
	'canScroll' => false,
	'atStart'   => true,
	'atEnd'     => true,
	'progress'  => '0 1',
);
// The strips at the edges of the row need a color. A section style brings its own.
$ground = str_contains( $attributes['className'] ?? '', 'is-style-section' ) ? 'uwp-section' : 'uwp-section uwp-ground uwp-ground--page';
?>
<section 
<?php
echo get_block_wrapper_attributes(
	array(
		'data-wp-interactive' => 'uwp-shaderbit/team',
		'class'               => $ground,
	)
) . ' ' . wp_interactivity_data_wp_context( $start );
?>
>
	<div class="wp-block-uwp-shaderbit-team__head uwp-reveal">
		<?php if ( '' !== $title ) : ?>
			<h2 class="uwp-title uwp-title--section"><?php echo esc_html( $label ); ?></h2>
		<?php endif; ?>
		<div class="wp-block-uwp-shaderbit-team__arrows" hidden data-wp-bind--hidden="!context.canScroll">
			<button type="button" class="uwp-round" aria-label="<?php esc_attr_e( 'Previous person', 'shaderbit-dev-blocks' ); ?>" aria-disabled="true" data-wp-bind--aria-disabled="context.atStart" data-wp-on--click="actions.previous">
				<?php echo wp_get_icon( 'uwp-shaderbit/chevron-left' ); ?>
			</button>
			<button type="button" class="uwp-round" aria-label="<?php esc_attr_e( 'Next person', 'shaderbit-dev-blocks' ); ?>" aria-disabled="true" data-wp-bind--aria-disabled="context.atEnd" data-wp-on--click="actions.next">
				<?php echo wp_get_icon( 'uwp-shaderbit/chevron-right' ); ?>
			</button>
		</div>
	</div>
	<div class="wp-block-uwp-shaderbit-team__window" data-wp-class--has-before="!context.atStart" data-wp-class--has-after="!context.atEnd">
	<div class="wp-block-uwp-shaderbit-team__track" role="region" aria-label="<?php echo esc_attr( $label ); ?>" tabindex="0" data-wp-init="callbacks.watch" data-wp-on--scroll="actions.follow" data-wp-on--pointerdown="actions.drag" data-wp-on--wheel="actions.wheel" data-wp-on--keydown="actions.press">
		<ul class="wp-block-uwp-shaderbit-team__list uwp-list" role="list">
			<?php foreach ( $people as $person ) : ?>
				<li class="wp-block-uwp-shaderbit-team__person uwp-reveal"><?php echo $person; ?></li>
			<?php endforeach; ?>
		</ul>
	</div>
	</div>
	<div class="wp-block-uwp-shaderbit-team__progress" hidden data-wp-bind--hidden="!context.canScroll"><span class="wp-block-uwp-shaderbit-team__bar" data-wp-style--scale="context.progress"></span></div>
</section>
