<!DOCTYPE html>
<html lang="en" class="antialiased">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>{{ $title ?? 'Login' }} - Portal LPK/SO JEA SERVICE INDONESIA</title>

    {{-- Vite (tailwind + js) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Lucide icons --}}
    <script src="https://unpkg.com/lucide@latest" defer></script>

    {{-- Small inline tweaks to match AICC visuals precisely --}}
    <style>
      /* background subtle */
      body { background: #fafbfd; }

      /* center container */
      .aicc-card {
        border-radius: 14px;
        box-shadow: 0 6px 22px rgba(22,28,37,0.08);
        border: 1px solid rgba(22,28,37,0.04);
      }

      /* input style like AICC */
      .aicc-input {
        background: #eef5ff; /* soft blue */
        border: 1px solid rgba(71,88,255,0.06);
        padding-left: 3rem;
        padding-right: 1rem;
        height: 56px;
        border-radius: 10px;
        box-shadow: none;
      }

      .aicc-input::placeholder { color: rgba(17,24,39,0.35); }

      /* icon inside input */
      .aicc-input-icon {
        left: 14px;
        color: rgba(71,88,255,0.9);
      }

      /* action button */
      .aicc-btn {
        background: linear-gradient(90deg,#5b6df6,#6a5df6);
        box-shadow: 0 8px 22px rgba(91,109,246,0.12);
      }

      /* logo sizing */
      .aicc-logo { width: 160px; max-width: 34vw; }

      @media (max-width: 640px) {
        .aicc-logo { width: 140px; }
        .aicc-input { height: 48px; }
      }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center">

    @yield('content')

    <script>
      document.addEventListener('alpine:init', () => {});
      // Render lucide icons if loaded
      if (window.lucide) window.lucide.createIcons();
    </script>
</body>
</html>
