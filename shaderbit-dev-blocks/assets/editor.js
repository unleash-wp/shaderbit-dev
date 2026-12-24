/*
 * What the editor needs besides the blocks: icons in color, buttons in the toolbar, a note about the icon picker and the values of the bindings.
 */
( (
	{ blockEditor, blocks, components, compose, data, element, hooks, i18n },
	{ logo, details, icons },
) => {
	const { createElement } = element;
	hooks.addFilter(
		'blocks.registerBlockType',
		'shaderbit-dev-blocks/icon',
		( settings, name ) => {
			if ( ! name.startsWith( 'uwp-shaderbit/' ) ) {
				return settings;
			}
			const src = settings.icon?.src ?? settings.icon;
			return {
				...settings,
				icon: { src, background: '#363950', foreground: '#ffd952' },
			};
		},
	);

	blocks.updateCategory( 'unleashwp', {
		icon: createElement( 'img', {
			src: logo,
			alt: '',
			width: 24,
			height: 24,
		} ),
	} );

	// Every block gets buttons to add before, to add after and to delete. A row gets one more of its kind. Around a section
	// WordPress opens an empty line, where the next block is chosen.
	const REPEATED = [
		'uwp-shaderbit/person',
		'uwp-shaderbit/service',
	];

	function Buttons( { name, clientId } ) {
		const isRow = REPEATED.includes( name );
		const { parent, index, canAdd, canRemove } = data.useSelect(
			( select ) => {
				const editor = select( 'core/block-editor' );
				const root = editor.getBlockRootClientId( clientId );
				const isFree = editor.getBlockEditingMode( clientId ) === 'default';
				const added = isRow ? name : blocks.getDefaultBlockName();
				return {
					parent: root,
					index: editor.getBlockIndex( clientId ),
					canAdd: isFree && editor.canInsertBlockType( added, root ),
					canRemove: isFree && editor.canRemoveBlock( clientId ),
				};
			},
			[ name, clientId, isRow ],
		);
		const { insertBlock, insertBeforeBlock, insertAfterBlock, removeBlock } =
			data.useDispatch( 'core/block-editor' );
		const insert = ( position ) =>
			insertBlock( blocks.createBlock( name ), position, parent );
		const before = () =>
			isRow ? insert( index ) : insertBeforeBlock( clientId );
		const after = () =>
			isRow ? insert( index + 1 ) : insertAfterBlock( clientId );
		const button = ( icon, label, onClick ) =>
			createElement( components.ToolbarButton, { icon, label, onClick } );

		if ( ! canAdd && ! canRemove ) {
			return null;
		}
		return createElement(
			blockEditor.BlockControls,
			null,
			createElement(
				components.ToolbarGroup,
				null,
				canAdd && button( 'insert-before', i18n.__( 'Add before' ), before ),
				canAdd && button( 'insert-after', i18n.__( 'Add after' ), after ),
				canRemove &&
					button( 'trash', i18n.__( 'Delete' ), () => removeBlock( clientId ) ),
			),
		);
	}

	// The icon picker costs money, so everybody sees where it comes from.
	const iconNotice = createElement(
		blockEditor.InspectorControls,
		null,
		createElement(
			components.PanelBody,
			{ title: 'Easy SVG Pro' },
			createElement( 'p', null, icons.text ),
			createElement( components.ExternalLink, { href: icons.url }, icons.link ),
		),
	);

	hooks.addFilter(
		'editor.BlockEdit',
		'shaderbit-dev-blocks/toolbar',
		compose.createHigherOrderComponent(
			( BlockEdit ) => ( props ) =>
				createElement(
					element.Fragment,
					null,
					createElement( BlockEdit, props ),
					props.isSelected &&
						props.name.startsWith( 'uwp-shaderbit/' ) &&
						createElement( Buttons, props ),
					props.isSelected && icons.blocks.includes( props.name ) && iconNotice,
				),
			'withToolbarButtons',
		),
		20, // After Easy Fields, so the note stands below its button.
	);

	// The editor shows the real value of a bound paragraph or button, not the stored text.
	blocks.registerBlockBindingsSource( {
		name: 'uwp-shaderbit/detail',
		getValues: ( { bindings } ) =>
			Object.fromEntries(
				Object.entries( bindings ).map( ( [ attribute, { args } ] ) => [
					attribute,
					details[ args?.key ]?.value ?? '',
				] ),
			),
		getFieldsList: () =>
			Object.entries( details ).map( ( [ key, { label } ] ) => ( {
				label,
				type: 'string',
				args: { key },
			} ) ),
	} );
} )( window.wp, window.uwpShaderbitBlocks );
