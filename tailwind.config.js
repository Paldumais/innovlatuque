/** @type {import('tailwindcss').Config} */
module.exports = {
	content: [ './*.php', './template-parts/*.php', './assets/js/*.js' ],
	darkMode: 'class',
	theme: {
		extend: {
			fontFamily: { sans: [ 'DM Sans', 'system-ui', 'sans-serif' ] },
		},
	},
	plugins: [ require( '@tailwindcss/typography' ) ],
};
