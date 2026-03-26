<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', '2026 Annual Meetings | African Development Bank')</title>
  <link rel="stylesheet" href="{{ asset('css/afdb.css') }}">
</head>
<body class="guest-page">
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
          <nav class="nav-links" aria-label="Main Navigation">
            <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
            <a href="{{ route('sessions') }}" class="nav-link {{ request()->routeIs('sessions') ? 'active' : '' }}">Programme</a>
            <a href="{{ route('speakers') }}" class="nav-link {{ request()->routeIs('speakers') ? 'active' : '' }}">Speakers</a>
            <a href="{{ route('map') }}" class="nav-link {{ request()->routeIs('map') ? 'active' : '' }}">Your stay</a>
            <a href="{{ route('qa') }}" class="nav-link {{ request()->routeIs('qa') ? 'active' : '' }}">Knowledge events</a>
            <a href="{{ route('login') }}" class="nav-cta">Login</a>
          </nav>
        </div>
      </div>
    </header>

    <main class="page-wrap">
      @yield('content')
    </main>
  </div>
</body>
</html>
