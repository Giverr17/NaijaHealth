export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],
    theme: {
        extend: {
            colors: {
                primary: {
                    DEFAULT: '#6B3A2A',
                    light: '#8B4E38',
                    dark: '#4A2518',
                },
                accent: {
                    DEFAULT: '#E8956D',
                    dark: '#D4784E',
                },
                brand: {
                    bg: '#FDF6F0',
                    bg2: '#FAF0E6',
                    bg3: '#F5E6D8',
                    border: '#E8D5C4',
                    mid: '#7A4E3A',
                    dark: '#2A1810',
                },
            },
            fontFamily: {
                sans: ['Nunito', 'sans-serif'],
                heading: ['Playfair Display', 'serif'],
            },
            borderRadius: {
                card: '14px',
            },
        },
    },
    plugins: [],
};
