<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>TAROSA</title>
  <link rel="icon" type="image/png" href="{{ asset('images/emblem.png') }}">
  <link
    href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=DM+Sans:wght@400;500;700&display=swap"
    rel="stylesheet">
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
  <style>
    body {
      font-family: 'DM Sans', sans-serif;
      background: #F5F0E5;
      color: #292D29
    }

    h1,
    h2,
    h3 {
      color: #183F32;
      font-weight: 500;
      letter-spacing: -.01em
    }

    .btn {
      display: inline-block;
      background: #183F32;
      color: #F5F0E5;
      padding: .8rem 1.4rem;
      border-radius: .6rem;
      font-weight: 700
    }

    .btn:disabled {
      opacity: .6
    }

    a:focus-visible,
    button:focus-visible {
      outline: 3px solid #A8874E;
      outline-offset: 2px
    }
  </style>
</head>

<body class="min-h-screen flex flex-col">
  <header class="bg-white border-b border-[#e3dccb]">
    <nav class="max-w-6xl mx-auto px-5 py-3 flex flex-wrap items-center gap-6 text-sm">
      <a href="{{ route('home') }}" class="mr-auto flex items-center gap-2.5">
        <img src="{{ asset('images/emblem.png') }}" alt="Emblem TAROSA" class="h-10 w-auto object-contain">
        <img src="{{ asset('images/tarosa.png') }}" alt="TAROSA" class="h-11 w-auto object-contain">
      </a>
      @foreach (['home' => 'Home', 'detection' => 'Detection', 'library' => 'Disease Library', 'about' => 'About'] as $r => $label)
        <a href="{{ route($r) }}"
          class="pb-1 border-b-2 {{ request()->routeIs($r . '*') ? 'border-[#527B58] font-bold' : 'border-transparent' }}">{{ $label }}</a>
      @endforeach
    </nav>
  </header>
  <main class="flex-1">@yield('content')</main>
  <footer class="bg-[#183F32] text-[#F5F0E5] py-10">
    <div class="max-w-6xl mx-auto px-5 flex flex-wrap justify-between gap-4">
      <p class="text-2xl" style="font-family:'Cormorant Garamond',serif">TAROSA</p>
      <p class="text-sm">Inspired by Nusantara, rooted in nature</p>
    </div>
  </footer>
</body>

</html>