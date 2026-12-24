<?php
/**
 * Output of the block "Questions and answers". The accordion of WordPress opens and closes the answers.
 *
 * @package shaderbit-dev-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$title = trim( $attributes['title'] ?? '' );
$text  = trim( $attributes['text'] ?? '' );
$items = '';
foreach ( range( 1, 8 ) as $number ) {
	$question = trim( $attributes[ "question_$number" ] ?? '' );
	$answer   = trim( $attributes[ "answer_$number" ] ?? '' );
	if ( '' === $question || '' === $answer ) {
		continue;
	}
	$items .= sprintf(
		'<!-- wp:accordion-item %1$s --><div class="wp-block-accordion-item uwp-reveal%2$s">
		<!-- wp:accordion-heading --><h3 class="wp-block-accordion-heading has-icon has-icon-right uwp-title uwp-title--small"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title">%3$s</span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3><!-- /wp:accordion-heading -->
		<!-- wp:accordion-panel --><div role="region" class="wp-block-accordion-panel">%4$s</div><!-- /wp:accordion-panel -->
		</div><!-- /wp:accordion-item -->',
		'' === $items ? '{"className":"uwp-reveal","openByDefault":true}' : '{"className":"uwp-reveal"}',
		'' === $items ? ' is-open' : '',
		esc_html( $question ),
		wpautop( esc_html( $answer ) )
	);
}
if ( '' === $title . $text . $items ) {
	return;
}
if ( '' !== $items ) {
	// "questions" puts them into the structured data as well, see inc/schema.php.
	$items = do_blocks( '<!-- wp:accordion {"questions":true} --><div role="group" class="wp-block-accordion">' . $items . '</div><!-- /wp:accordion -->' );
}
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'uwp-section' ) ); ?>>
	<div class="wp-block-uwp-shaderbit-questions__inner">
		<?php if ( '' !== $title . $text ) : ?>
			<div class="wp-block-uwp-shaderbit-questions__head">
				<?php if ( '' !== $title ) : ?>
					<h2 class="uwp-title uwp-title--section uwp-reveal"><?php echo esc_html( $title ); ?></h2>
				<?php endif; ?>
				<?php if ( '' !== $text ) : ?>
					<p class="uwp-text uwp-reveal"><?php echo nl2br( esc_html( $text ), false ); ?></p>
				<?php endif; ?>
			</div>
		<?php endif; ?>
		<div class="wp-block-uwp-shaderbit-questions__list"><?php echo $items; ?></div>
	</div>
</section>
