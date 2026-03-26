@extends('layouts.app')
@section('title', 'Admin Dashboard – AFDB 2026')

@section('content')

<div class="admin-layout">

  <!-- ── SIDEBAR ── -->
  <aside class="admin-sidebar">
    <div style="padding: 0 1.25rem 1rem; border-bottom: 1px solid rgba(255,255,255,0.06); margin-bottom: 0.5rem;">
      <div style="font-size: 12px; color: var(--text-muted);">Logged in as</div>
      <div style="font-size: 14px; color: var(--white); font-weight: 500; margin-top: 2px;">{{ auth()->user()->name }}</div>
      <span class="badge badge-gold" style="margin-top: 4px;">Super Admin</span>
    </div>

    <div class="sidebar-section-label">Overview</div>
    <a href="{{ route('admin.dashboard') }}"         class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><span class="sidebar-icon">📊</span> Dashboard</a>
    <a href="{{ route('admin.sessions') }}"          class="sidebar-link {{ request()->routeIs('admin.sessions*') ? 'active' : '' }}"><span class="sidebar-icon">📅</span> Sessions</a>
    <a href="{{ route('admin.qa') }}"                class="sidebar-link {{ request()->routeIs('admin.qa*')       ? 'active' : '' }}"><span class="sidebar-icon">❓</span> Q&amp;A / MCQ</a>
    <a href="{{ route('admin.users') }}"             class="sidebar-link {{ request()->routeIs('admin.users*')    ? 'active' : '' }}"><span class="sidebar-icon">👥</span> User Responses</a>

    <div class="sidebar-section-label">Content</div>
    <a href="{{ route('admin.speakers') }}"          class="sidebar-link {{ request()->routeIs('admin.speakers*') ? 'active' : '' }}"><span class="sidebar-icon">🎤</span> Speakers</a>

    <div class="sidebar-section-label">Settings</div>
    <a href="{{ route('home') }}" class="sidebar-link"><span class="sidebar-icon">↩</span> Back to Site</a>
  </aside>

  <!-- ── MAIN ── -->
  <main class="admin-main">
    <div class="admin-header">
      <div class="admin-title">Dashboard</div>
      <div class="admin-subtitle">Welcome back — here's what's happening with AFDB Annual Meeting 2026.</div>
    </div>

    @if(session('success'))
      <div class="flash flash-success">{{ session('success') }}</div>
    @endif

    <!-- Stats Row -->
    <div class="stats-row">
      <div class="stat-card">
        <div class="stat-card-label">Total Participants</div>
        <div class="stat-card-num">{{ number_format($stats['participants']) }}</div>
        <div class="stat-card-change change-up">↑ 12% this week</div>
      </div>
      <div class="stat-card">
        <div class="stat-card-label">Total Responses</div>
        <div class="stat-card-num">{{ number_format($stats['responses']) }}</div>
        <div class="stat-card-change change-up">↑ 8% today</div>
      </div>
      <div class="stat-card">
        <div class="stat-card-label">Active Sessions</div>
        <div class="stat-card-num">{{ $stats['sessions'] }}</div>
        <div class="stat-card-change" style="color: var(--text-muted);">Across 5 days</div>
      </div>
      <div class="stat-card">
        <div class="stat-card-label">Avg. Engagement</div>
        <div class="stat-card-num">74%</div>
        <div class="stat-card-change change-up">↑ 5pts</div>
      </div>
    </div>

    <!-- Charts Grid -->
    <div class="admin-grid">
      <div class="admin-card">
        <div class="admin-card-title">
          Session Engagement
          <a href="{{ route('admin.sessions') }}" class="admin-card-action">View all →</a>
        </div>
        <div class="chart-bar-wrap">
          @foreach($topSessions as $s)
          <div class="chart-bar-row">
            <div class="chart-bar-label">{{ Str::limit($s->title, 12) }}</div>
            <div class="chart-bar-track">
              <div class="chart-bar-fill" data-width="{{ $s->pct }}%"
                   style="width:{{ $s->pct }}%; background: var(--gold);"></div>
            </div>
            <div class="chart-bar-val">{{ $s->responses }}</div>
          </div>
          @endforeach
        </div>
      </div>

      <div class="admin-card">
        <div class="admin-card-title">Recent Registrations</div>
        <div class="table-wrap">
          <table>
            <thead><tr><th>Name</th><th>Session</th><th>Time</th></tr></thead>
            <tbody>
              @foreach($recentRegistrations as $reg)
              <tr>
                <td>{{ $reg->name }}</td>
                <td>{{ Str::limit($reg->session_title, 20) }}</td>
                <td style="color:var(--text-muted)">{{ $reg->created_at->diffForHumans() }}</td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </main>
</div>

@endsection
