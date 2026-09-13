/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/views/**/*.blade.php",
    "./app/Livewire/**/*.php",
  ],
  theme: {
    extend: {
      colors: {
        paper: {
          DEFAULT: "#F5F7F6",
          dim: "#EDF1EF",
        },
        ink: {
          DEFAULT: "#12241F",
          soft: "#3E5750",
        },
        brand: {
          50: "#EAF4F0",
          100: "#CFE6DC",
          200: "#9FCDB9",
          300: "#6FB496",
          400: "#3E9A72",
          500: "#0F6B54", // primary
          600: "#0C5744",
          700: "#0A4636",
          800: "#073328",
          900: "#04211A",
        },
        amber: {
          DEFAULT: "#E8A33D",
          dark: "#C4842A",
        },
        line: "#D8E3DE",
        brick: {
          50: "#F7E9E7",
          DEFAULT: "#B23A2E",
          800: "#6B231C",
        },
      },
      fontFamily: {
        display: ["'Space Grotesk'", "sans-serif"],
        body: ["'IBM Plex Sans'", "sans-serif"],
      },
      borderRadius: {
        sm: "3px",
        DEFAULT: "4px",
        md: "6px",
        lg: "8px",
      },
      boxShadow: {
        card: "0 1px 2px rgba(18, 36, 31, 0.06)",
      },
      maxWidth: {
        prose: "68ch",
      },
    },
  },
  plugins: [],
};
