<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'AFDB Annual Meeting 2026')</title>

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

  <!-- Main CSS -->
  <link rel="stylesheet" href="{{ asset('css/afdb.css') }}">

  @stack('styles')
</head>
<body>

  <!-- ── TOP NAV ── -->
  <nav class="topnav">
    <a href="{{ route('home') }}" class="nav-logo">
      <div class="nav-logo-icon">AB</div>
      <div>
        <div class="nav-logo-text">AfDB Annual Meeting</div>
        <div class="nav-logo-sub">Abidjan, Côte d'Ivoire · May 2026</div>
      </div>
    </a>

    <button class="nav-mobile-toggle" id="nav-mobile-toggle" aria-label="Toggle menu">☰</button>

    <div class="nav-links" id="nav-links-wrap">
      <a href="{{ route('home') }}"     class="nav-link {{ request()->routeIs('home')     ? 'active' : '' }}">Home</a>
      <a href="{{ route('sessions') }}" class="nav-link {{ request()->routeIs('sessions') ? 'active' : '' }}">Sessions</a>
      <a href="{{ route('speakers') }}" class="nav-link {{ request()->routeIs('speakers') ? 'active' : '' }}">Speakers</a>
      <a href="{{ route('map') }}"      class="nav-link {{ request()->routeIs('map')      ? 'active' : '' }}">Africa Map</a>
      <a href="{{ route('qa') }}"       class="nav-link {{ request()->routeIs('qa')       ? 'active' : '' }}">Q&amp;A</a>
      @auth
        @if(auth()->user()->is_admin)
          <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}">Admin</a>
        @endif
        <a href="{{ route('logout') }}" class="nav-cta"
           onclick="event.preventDefault();document.getElementById('logout-form').submit()">Logout</a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none">@csrf</form>
      @else
        <a href="{{ route('login') }}" class="nav-cta">Register / Login</a>
      @endauth
    </div>
  </nav>

  <!-- ── MAIN CONTENT ── -->
  <main class="page-wrap">
    @if(session('success'))
      <div style="padding: 0 6%; padding-top: 1.5rem;">
        <div class="flash flash-success">{{ session('success') }}</div>
      </div>
    @endif
    @if(session('error'))
      <div style="padding: 0 6%; padding-top: 1.5rem;">
        <div class="flash flash-error">{{ session('error') }}</div>
      </div>
    @endif

    @yield('content')
  </main>

  <!-- ── FOOTER ── -->
  @unless(request()->routeIs('admin.*'))
  <footer class="footer">
    <div class="footer-grid">
      <div>
        <div class="footer-brand-name">AfDB Annual Meeting 2026</div>
        <div class="footer-brand-desc">The premier forum for Africa's development community, bringing together leaders, investors, and innovators from around the world.</div>
      </div>
      <div>
        <div class="footer-col-title">Quick Links</div>
        <ul class="footer-links">
          <li><a href="{{ route('sessions') }}">Sessions</a></li>
          <li><a href="{{ route('speakers') }}">Speakers</a></li>
          <li><a href="{{ route('map') }}">Africa Map</a></li>
          <li><a href="{{ route('qa') }}">Q&amp;A Challenge</a></li>
        </ul>
      </div>
      <div>
        <div class="footer-col-title">Event Info</div>
        <ul class="footer-links">
          <li>Venue &amp; Travel</li>
          <li>Accommodation</li>
          <li>Media Center</li>
          <li>FAQs</li>
        </ul>
      </div>
      <div>
        <div class="footer-col-title">Contact</div>
        <ul class="footer-links">
          <li>meetings@afdb.org</li>
          <li>+225 20 26 39 00</li>
          <li>Abidjan HQ</li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <div class="footer-copy">© 2026 African Development Bank Group. All rights reserved.</div>
      <div class="footer-copy">Built with Laravel 11 · MySQL · AWS</div>
    </div>
  </footer>
  @endunless

  <!-- JS -->
  <script src="{{ asset('js/afdb.js') }}?v={{ @filemtime(public_path('js/afdb.js')) }}"></script>
  @stack('scripts')
</body>
</html>
