<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    theme: {
      extend: {
        fontFamily: {
          display: ['"Cormorant Garamond"', 'serif'],
          body:    ['"Outfit"', 'sans-serif'],
        },
        colors: {
          navy: {
            50:  '#f0f2f8',
            100: '#d9dff0',
            200: '#b3bee0',
            300: '#8090c8',
            400: '#5060a8',
            500: '#3a4a8a',
            600: '#2d3a70',
            700: '#1e2850',
            800: '#141a38',
            900: '#0c1024',
          },
          gold: {
            100: '#fdf5dc',
            300: '#f5d87a',
            400: '#e8c040',
            500: '#c9a227',
            600: '#a07c10',
          },
          stone: {
            50:  '#fafaf9',
            100: '#f5f5f4',
            200: '#e7e5e4',
          }
        }
      }
    }
  }
</script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
  body { font-family: 'Outfit', sans-serif; background: #fafaf9; }
  h1,h2,h3,.font-display { font-family: 'Cormorant Garamond', serif; }

  .dot-bg {
    background-color: #fafaf9;
    background-image: radial-gradient(#c9a22720 1px, transparent 1px);
    background-size: 24px 24px;
  }
  .card-hover {
    transition: transform 0.28s ease, box-shadow 0.28s ease;
  }
  .card-hover:hover {
    transform: translateY(-5px);
    box-shadow: 0 24px 48px rgba(20,26,56,0.10);
  }
  input:focus, select:focus, textarea:focus {
    outline: none;
    box-shadow: 0 0 0 2px #3a4a8a;
  }
  .btn-primary {
    background: #1e2850;
    color: #fff;
    transition: background 0.2s, transform 0.15s;
  }
  .btn-primary:hover { background: #141a38; transform: translateY(-1px); }
  .btn-gold {
    background: #c9a227;
    color: #fff;
    transition: background 0.2s;
  }
  .btn-gold:hover { background: #a07c10; }
  .tag-pill {
    display: inline-block;
    padding: 2px 11px;
    border-radius: 999px;
    font-size: 0.68rem;
    font-weight: 600;
    letter-spacing: 0.06em;
    text-transform: uppercase;
  }
</style>
