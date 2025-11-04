tailwind.config = {
    theme: {
        extend: {
            colors: {
                // Base & Semantic Colors
                'background': 'hsl(0 0% 100%)',          // White
                'foreground': 'hsl(240 10% 3.9%)',       // Near Black
                'muted-foreground': 'hsl(240 5% 64.9%)', // Gray
                'border': 'hsl(214.3 31.8% 91.4%)',      // Light Gray Border
                'secondary': '#083808ff',                /* Darker Green for Footer */
                'secondary-foreground': 'hsl(0 0% 98%)', // Off-White for Footer Text
                
                // Custom FEU Colors
                'green': '#0a3b00ff', /* Main FEU Green */
                'green-dark': '#0c2d1c',
                'gold': '#ffd900f3',  /* Main FEU Gold */
            },
            fontFamily: {
                sans: ['Inter', 'sans-serif'],
                heading: ['Inter', 'sans-serif'],
            },
            // Custom animation for better visual flow
            animation: {
                'fade-in': 'fadeIn 1s ease-out forwards',
            },
            keyframes: {
                fadeIn: {
                    '0%': { opacity: 0, transform: 'translateY(10px)' },
                    '100%': { opacity: 1, transform: 'translateY(0)' },
                },
            }
        },
    }
}