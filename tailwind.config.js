/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],
    theme: {
        extend: {
            colors: {
                primary: {
                    DEFAULT: '#F54B64',
                    50: '#fef2f4',
                    100: '#fde6e9',
                    200: '#fbd0d8',
                    300: '#f7a8b5',
                    400: '#f2758a',
                    500: '#F54B64',
                    600: '#e02242',
                    700: '#bc1637',
                    800: '#9d1533',
                    900: '#861530',
                },
                secondary: {
                    DEFAULT: '#F78361',
                    50: '#fff5f2',
                    100: '#ffe8e0',
                    200: '#ffd5c5',
                    300: '#ffb899',
                    400: '#fa916b',
                    500: '#F78361',
                    600: '#e45d32',
                    700: '#c04826',
                    800: '#9e3c23',
                    900: '#823524',
                },
                surface: {
                    DEFAULT: '#121212',
                    100: '#1a1a1a',
                    200: '#242424',
                    300: '#2a2a2a',
                    400: '#3a3a3a',
                    500: '#535353',
                },
            },
            fontFamily: {
                sans: ['Inter', 'system-ui', 'sans-serif'],
            },
        },
    },
    plugins: [
        require('@tailwindcss/forms'),
    ],
}
