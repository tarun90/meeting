<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', '2026 Annual Meetings | African Development Bank')</title>

  <link rel="stylesheet" href="{{ asset('css/afdb.css') }}">
  @stack('styles')
</head>
<body>
  <div class="am-shell">
    <header id="annualmeetings-header">
      <div class="am-topbar">
        <div class="am-container am-topbar-inner">
          <div class="am-topbar-text">2026 Annual Meetings</div>
          <div class="am-topbar-lang">EN</div>
        </div>
      </div>

      <div class="am-navbar-wrap">
        <div class="am-container am-navbar">
          <a href="{{ route('home') }}" class="am-logo" aria-label="African Development Bank">
            <img src="https://am.afdb.org/sites/default/files/afdb_logo.png" alt="African Development Bank Group logo">
          </a>

          <button class="nav-mobile-toggle" id="nav-mobile-toggle" aria-label="Toggle menu">☰</button>

          <nav class="nav-links" id="nav-links-wrap" aria-label="Main Navigation">
            <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
            <a href="{{ route('sessions') }}" class="nav-link {{ request()->routeIs('sessions') ? 'active' : '' }}">Programme</a>
            <a href="{{ route('speakers') }}" class="nav-link {{ request()->routeIs('speakers') ? 'active' : '' }}">Speakers</a>
            <a href="{{ route('map') }}" class="nav-link {{ request()->routeIs('map') ? 'active' : '' }}">Your stay</a>
            <a href="{{ route('qa') }}" class="nav-link {{ request()->routeIs('qa') ? 'active' : '' }}">Knowledge events</a>
            @auth
              @if(auth()->user()->is_admin)
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}">Admin</a>
              @endif
              <a href="{{ route('logout') }}" class="nav-link nav-logout" onclick="event.preventDefault();document.getElementById('logout-form').submit()">Logout</a>
              <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none">@csrf</form>
            @else
              <a href="{{ route('login') }}" class="nav-cta">Login</a>
            @endauth
          </nav>
        </div>
      </div>
    </header>

    <main class="page-wrap">
      @if(session('success'))
        <div class="am-container am-flash-wrap">
          <div class="flash flash-success">{{ session('success') }}</div>
        </div>
      @endif
      @if(session('error'))
        <div class="am-container am-flash-wrap">
          <div class="flash flash-error">{{ session('error') }}</div>
        </div>
      @endif

      @yield('content')
    </main>

    @unless(request()->routeIs('admin.*'))
      <footer class="am-footer">
        <div class="am-container am-footer-grid">
          <div class="am-footer-brand">
            <img src="https://am.afdb.org/sites/default/files/afdb_logo.png" alt="African Development Bank Group logo">
            <p>Mobilising Africa's Development Financing at Scale in a Multi-Polar World.</p>
          </div>
          <div>
            <h4>AFDB Group</h4>
            <ul>
              <li><a href="https://mapafrica.afdb.org/" target="_blank" rel="noopener noreferrer">MapAfrica</a></li>
              <li><a href="https://www.afdb.org/" target="_blank" rel="noopener noreferrer">African Development Bank</a></li>
            </ul>
          </div>
          <div>
            <h4>Quick Links</h4>
            <ul>
              <li><a href="{{ route('home') }}">Home</a></li>
              <li><a href="{{ route('sessions') }}">Programme</a></li>
              <li><a href="{{ route('speakers') }}">Speakers</a></li>
            </ul>
          </div>
          <div>
            <h4>Spotlight</h4>
            <ul>
              <li><a href="{{ route('qa') }}">Knowledge events</a></li>
              <li><a href="{{ route('map') }}">Your stay</a></li>
              <li><a href="https://am.afdb.org/en/press_releases" target="_blank" rel="noopener noreferrer">Press Releases</a></li>
            </ul>
          </div>
        </div>
        <div class="am-container am-footer-bottom">© 2026- African Development Bank Group</div>
      </footer>
    @endunless
  </div>

  <script src="{{ asset('js/afdb.js') }}"></script>
  @stack('scripts')
</body>
</html>
