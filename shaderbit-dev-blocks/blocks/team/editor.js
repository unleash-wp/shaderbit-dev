/*
 * In the editor all people stand below each other in rows, so every one can be reached.
 */
( ( { blockEditor, blocks, element, i18n } ) => {
	const { InnerBlocks, RichText, useBlockProps, useInnerBlocksProps } = blockEditor;
	const { createElement } = element;
	const css = 'wp-block-uwp-shaderbit-team';

	blocks.registerBlockType( 'uwp-shaderbit/team', {
		edit: function Edit( { attributes, setAttributes } ) {
			const list = useInnerBlocksProps(
				{ className: `${ css }__list ${ css }__list--all` },
				{
					allowedBlocks: [ 'uwp-shaderbit/person' ],
					template: [ [ 'uwp-shaderbit/person' ], [ 'uwp-shaderbit/person' ] ],
					orientation: 'horizontal',
				},
			);
			return createElement(
				'div',
				useBlockProps( { className: 'uwp-section' } ),
				createElement(
					'div',
					{ className: `${ css }__head` },
					createElement( RichText, {
						tagName: 'h2',
						className: 'uwp-title uwp-title--section',
						value: attributes.title,
						allowedFormats: [],
						placeholder: i18n.__( 'Heading', 'shaderbit-dev-blocks' ),
						onChange: ( title ) => setAttributes( { title } ),
					} ),
				),
				createElement( 'div', list ),
			);
		},
		save: () => createElement( InnerBlocks.Content ),
	} );
} )( window.wp );
