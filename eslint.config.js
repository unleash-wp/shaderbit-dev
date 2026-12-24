const wordpress = require( '@wordpress/eslint-plugin' );

module.exports = [
	{ ignores: [ '**/*.min.js' ] },
	...wordpress.configs.recommended,
	{
		rules: {
			// WordPress brings these modules, they are not installed here.
			'import/no-unresolved': [
				'error',
				{ ignore: [ '^@wordpress/interactivity' ] },
			],
		},
	},
];
