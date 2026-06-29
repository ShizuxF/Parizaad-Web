/** @type {import('tailwindcss').Config} */
module.exports = {
  darkMode: ["class"],
  content: ['./index.html', './src/**/*.{js,ts,jsx,tsx}'],
  theme: {
    extend: {
      colors: {
        border: "hsl(var(--border))",
        input: "hsl(var(--input))",
        ring: "hsl(var(--ring))",
        background: "hsl(var(--background))",
        foreground: "hsl(var(--foreground))",
        primary: {
          DEFAULT: "hsl(var(--primary))",
          foreground: "hsl(var(--primary-foreground))",
        },
        secondary: {
          DEFAULT: "hsl(var(--secondary))",
          foreground: "hsl(var(--secondary-foreground))",
        },
        destructive: {
          DEFAULT: "hsl(var(--destructive) / <alpha-value>)",
          foreground: "hsl(var(--destructive-foreground) / <alpha-value>)",
        },
        muted: {
          DEFAULT: "hsl(var(--muted))",
          foreground: "hsl(var(--muted-foreground))",
        },
        accent: {
          DEFAULT: "hsl(var(--accent))",
          foreground: "hsl(var(--accent-foreground))",
        },
        popover: {
          DEFAULT: "hsl(var(--popover))",
          foreground: "hsl(var(--popover-foreground))",
        },
        card: {
          DEFAULT: "hsl(var(--card))",
          foreground: "hsl(var(--card-foreground))",
        },
        'primary-dark': '#0a0a0f',
        'primary-charcoal': '#111118',
        'golden': '#d4a843',
        'golden-light': '#e8c76a',
        'golden-dark': '#a8822a',
        'border-gray': '#2a2a3a',
        'success': '#2ecc71',
        'danger': '#e74c3c',
      },
      fontFamily: {
        display: ['"Playfair Display"', 'serif'],
        body: ['Inter', 'sans-serif'],
        accent: ['"Great Vibes"', 'cursive'],
      },
      borderRadius: {
        xl: "calc(var(--radius) + 4px)",
        lg: "var(--radius)",
        md: "calc(var(--radius) - 2px)",
        sm: "calc(var(--radius) - 4px)",
        xs: "calc(var(--radius) - 6px)",
      },
      boxShadow: {
        xs: "0 1px 2px 0 rgb(0 0 0 / 0.05)",
        'golden': '0 4px 20px rgba(212,168,67,0.3)',
        'golden-lg': '0 6px 30px rgba(212,168,67,0.5)',
        'card': '0 8px 32px rgba(0,0,0,0.3)',
        'card-lg': '0 16px 48px rgba(0,0,0,0.4)',
        'booking': '0 20px 60px rgba(0,0,0,0.5)',
      },
      keyframes: {
        "accordion-down": {
          from: { height: "0" },
          to: { height: "var(--radix-accordion-content-height)" },
        },
        "accordion-up": {
          from: { height: "var(--radix-accordion-content-height)" },
          to: { height: "0" },
        },
        "gradient-shift": {
          "0%, 100%": { backgroundPosition: "0% 50%" },
          "50%": { backgroundPosition: "100% 50%" },
        },
        "glow-pulse": {
          "0%, 100%": { opacity: "0.3" },
          "50%": { opacity: "0.5" },
        },
        "ray-rotate": {
          "0%": { transform: "rotate(0deg)" },
          "100%": { transform: "rotate(360deg)" },
        },
        "ripple-expand": {
          "0%": { transform: "scale(0.5)", opacity: "0.3" },
          "100%": { transform: "scale(2)", opacity: "0" },
        },
        "icon-float": {
          "0%, 100%": { transform: "translateY(-5px)" },
          "50%": { transform: "translateY(5px)" },
        },
        "border-rotate": {
          "0%": { "--angle": "0deg" },
          "100%": { "--angle": "360deg" },
        },
        "lens-flare": {
          "0%": { opacity: "0", transform: "scale(0.8)" },
          "50%": { opacity: "0.4", transform: "scale(1)" },
          "100%": { opacity: "0", transform: "scale(0.8)" },
        },
        "float-up": {
          "0%": { transform: "translateY(100vh) translateX(0)", opacity: "0" },
          "10%": { opacity: "0.8" },
          "90%": { opacity: "0.3" },
          "100%": { transform: "translateY(-10vh) translateX(20px)", opacity: "0" },
        },
      },
      animation: {
        "accordion-down": "accordion-down 0.2s ease-out",
        "accordion-up": "accordion-up 0.2s ease-out",
        "gradient-shift": "gradient-shift 20s ease-in-out infinite",
        "glow-pulse": "glow-pulse 8s ease-in-out infinite",
        "ray-rotate": "ray-rotate 120s linear infinite",
        "ripple-expand": "ripple-expand 4s ease-out infinite",
        "icon-float": "icon-float 3s ease-in-out infinite",
        "border-rotate": "border-rotate 4s linear infinite",
        "lens-flare": "lens-flare 2s ease-out",
      },
    },
  },
  plugins: [require("tailwindcss-animate")],
}
