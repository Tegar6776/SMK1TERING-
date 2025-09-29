// tailwind.config.js (v3)
module.exports = {
	content: [
		"./resources/views/**/*.blade.php",
		"./resources/js/**/*.js",
		"./app/View/Components/**/*.php",
	],
	theme: {
		extend: {
			colors: {
				primary: "#1b2287",
				secondary: "#ffad00",
				accent: "#9e0b0f",
				success: "#10b981",
				warning: "#ffad00",
				danger: "#9e0b0f",
				light: "#f9fafb",
				dark: "#272727",
				"blue-acs": "#1b2287",
				"yellow-acs": "#ffad00",
				"red-acs": "#9e0b0f",
				"gray-acs-100": "#f5f5f5",
				"gray-acs-200": "#eaeaea",
				"gray-acs-300": "#d8d8d8",
				"gray-acs-400": "#cccccc",
				"gray-acs-500": "#999999",
				"gray-acs-600": "#666666",
				"gray-acs-700": "#333333",
			},
			fontFamily: {
				sans: ["Lato", "sans-serif"],
				serif: ["Lora", "serif"],
				display: ["Montserrat", "sans-serif"],
				heading: ['"Olde English"', "serif"],
				poppins: ["Poppins", "sans-serif"],
			},
			typography: ({ theme }) => ({
				DEFAULT: {
					css: {
						"--tw-prose-body": theme("colors.gray-acs-600"),
						"--tw-prose-headings": theme("colors.gray-acs-700"),
						"--tw-prose-lead": theme("colors.gray-acs-600"),
						"--tw-prose-links": theme("colors.primary"),
						"--tw-prose-bold": theme("colors.gray-acs-700"),
						"--tw-prose-counters": theme("colors.gray-acs-500"),
						"--tw-prose-bullets": theme("colors.gray-acs-400"),
						"--tw-prose-hr": theme("colors.gray-acs-200"),
						"--tw-prose-quotes": theme("colors.gray-acs-700"),
						"--tw-prose-quote-borders": theme("colors.gray-acs-200"),
						"--tw-prose-captions": theme("colors.gray-acs-500"),
						"--tw-prose-code": theme("colors.primary"),
						"--tw-prose-pre-code": theme("colors.gray-acs-200"),
						"--tw-prose-pre-bg": theme("colors.gray-acs-700"),
						"--tw-prose-th-borders": theme("colors.gray-acs-300"),
						"--tw-prose-td-borders": theme("colors.gray-acs-200"),
					},
				},
			}),
		},
	},
	plugins: [
		require("@tailwindcss/typography"), // jika kamu pakai prose
	],
};
