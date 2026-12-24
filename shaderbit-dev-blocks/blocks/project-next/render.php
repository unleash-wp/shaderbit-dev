<?php
/**
 * Output of the block "Next project".
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'uwp_shaderbit_next_project' ) ) {
	return; // The data comes from the plugin Shaderbit Blocks.
}

$next = uwp_shaderbit_next_project( (int) ( $block->context['postId'] ?? 0 ) );
if ( ! $next ) {
	echo uwp_shaderbit_empty_note( __( 'The next project shows here, on the page of a project.', 'shaderbit-dev-blocks' ) );
	return;
}
$project = uwp_shaderbit_project( $next );
?>
<nav 
<?php
echo get_block_wrapper_attributes(
	array(
		'class'      => 'uwp-ground uwp-ground--dark',
		'aria-label' => __( 'Next project', 'shaderbit-dev-blocks' ),
	)
);
?>
>
	<a class="wp-block-uwp-shaderbit-project-next__link" href="<?php echo esc_url( $project['url'] ); ?>" style="<?php echo esc_attr( "--uwp-shaderbit-shared:uwp-shaderbit-project-{$project['id']}" ); ?>">
		<span class="uwp-media uwp-media--fill uwp-veil uwp-veil--foot uwp-reveal">
			<?php
			echo uwp_shaderbit_image(
				$project['image'],
				'(min-width: 48rem) 100vw, 150vw',
				array(
					'class' => 'wp-block-uwp-shaderbit-project-next__image uwp-media__image',
					'alt'   => '',
				)
			);
			?>
		</span>
		<span class="wp-block-uwp-shaderbit-project-next__words uwp-reveal">
			<span class="uwp-text uwp-text--small uwp-text--strong"><?php esc_html_e( 'Next project', 'shaderbit-dev-blocks' ); ?></span>
			<span class="uwp-title uwp-title--section"><?php echo esc_html( $project['title'] ); ?></span>
		</span>
		<span class="wp-block-uwp-shaderbit-project-next__arrow uwp-round uwp-round--part"><?php echo wp_get_icon( 'uwp-shaderbit/chevron-right' ); ?></span>
	</a>
	<?php echo uwp_shaderbit_credit( $project['image'], true ); ?>
</nav>
