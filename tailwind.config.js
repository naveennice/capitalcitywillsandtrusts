/** @type {import('tailwindcss').Config} */

module.exports = {
	content: [
		'./*.php',
		'./assets/**/*.php',
		'./inc/**/*.php',
		'./templates/**/*.php',
		'./styles_scripts/src/css/*.css',
		'./styles_scripts/src/css/**/*.css',
		'./styles_scripts/src/js/*.js' ],
	safelist: [
		'bg-[#960F0F]',
		'bg-[#818285]',
		'bg-[#9AB1CA]',
		'bg-[#D6E0EA]',
		'bg-[#000000]',
		'bg-[#ffffff]',
	],
	theme: {
		extend: {
			colors: {
				primary: '#131F2E',
				secondary: '#3C5773',
				lightblue: '#9AB1CA',
				lightgrey: '#D6E0EA',
				darkgrey: '#333333',
				black: '#000000',
				white: '#ffffff',
			},
			screens: {
				'sm': '640px',
				'md': '768px',
				'lg': '1025px',
				'xl': '1281px',
				'2xl': '1441px',
				'3xl': '1681px',
				'4xl': '1790px',
			},
			fontFamily: {
				heading: ['Mongolian Baiti'],
				body: ['Onest'],
				body2: ['Red Hat Display']
			},
		},
	},
	plugins: [ require( 'tailwindcss-debug-screens' ) ],
};

