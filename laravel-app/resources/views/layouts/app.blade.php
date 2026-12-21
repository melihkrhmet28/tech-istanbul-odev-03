<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Bulut Altyapı & Servis Durum Portalı • Laravel')</title>
  <link rel="stylesheet" href="{{ asset('css/portal.css') }}">
</head>
<body>
  <header class="topbar">
    <div class="container topbar-inner">
      <a href="{{ route('home') }}" class="brand">
        <span class="brand-badge">TECH İSTANBUL</span>
        <span class="brand-title">Bulut Altyapı Portalı</span>
      </a>
      <nav class="nav-links" aria-label="Ana menü">
        <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Ana Sayfa</a>
        <a href="{{ route('architecture') }}" class="nav-link {{ request()->routeIs('architecture') ? 'active' : '' }}">Mimari &amp; Karşılaştırma</a>
        <a href="{{ url('/api/status') }}" class="nav-link">/api/status</a>
        <a href="{{ url('/api/services') }}" class="nav-link">/api/services</a>
        <span class="runtime-pill"><span class="runtime-dot"></span>Laravel {{ app()->version() }} (PHP {{ PHP_VERSION }})</span>
      </nav>
    </div>
  </header>

  @yield('content')

  <footer>
    <div class="container footer-inner">
      <span><strong>Melih Karaahmet</strong> • Tech Istanbul Bulut Teknolojileri Eğitimi (Ödev 03)</span>
      <span>Laravel {{ app()->version() }} • PHP {{ PHP_VERSION }} (Yerel Doğrulama)</span>
    </div>
  </footer>

  <script src="{{ asset('js/portal.js') }}"></script>
</body>
</html>
