@extends('layouts.app')
@section('title', 'Sessions – AFDB Annual Meeting 2026')

@section('content')

<section class="section section-dark">
  <div class="section-label">Programme</div>
  <h2 class="section-title">Sessions Schedule</h2>
  <p class="section-desc" style="margin-bottom: 2.5rem;">
    Browse all sessions by day. Click any session to register your interest.
  </p>

  <!-- Day Tabs -->
  <div class="session-tabs">
    <a href="{{ route('sessions') }}"              class="tab-btn {{ !request('day') ? 'active' : '' }}">All Days</a>
    <a href="{{ route('sessions', ['day'=>'may25']) }}" class="tab-btn {{ request('day')=='may25' ? 'active' : '' }}">May 25</a>
    <a href="{{ route('sessions', ['day'=>'may26']) }}" class="tab-btn {{ request('day')=='may26' ? 'active' : '' }}">May 26</a>
    <a href="{{ route('sessions', ['day'=>'may27']) }}" class="tab-btn {{ request('day')=='may27' ? 'active' : '' }}">May 27</a>
    <a href="{{ route('sessions', ['day'=>'may28']) }}" class="tab-btn {{ request('day')=='may28' ? 'active' : '' }}">May 28</a>
    <a href="{{ route('sessions', ['day'=>'may29']) }}" class="tab-btn {{ request('day')=='may29' ? 'active' : '' }}">May 29</a>
  </div>

  <!-- Sessions List -->
  <div class="sessions-grid">
    @forelse($sessions as $session)
    <div class="session-card">
      <div class="session-time">
        <div class="session-time-main">{{ $session->time_start }}</div>
        <div class="session-time-end">{{ $session->time_end }}</div>
      </div>
      <div>
        <span class="session-type type-{{ $session->type }}">
          {{ ucfirst($session->type === 'keynote' ? 'Keynote' : ($session->type === 'panel' ? 'Panel Discussion' : ($session->type === 'workshop' ? 'Workshop' : 'Breakout'))) }}
        </span>
        <div class="session-title">{{ $session->title }}</div>
        <div class="session-meta">
          <span>🎤 {{ $session->speaker }}</span>
          <span>📍 {{ $session->room }}</span>
          <span>👥 {{ $session->registrations_count ?? $session->responses }} registered</span>
        </div>
      </div>
      <form method="POST" action="{{ route('sessions.register') }}">
        @csrf
        <input type="hidden" name="session_id" value="{{ $session->id }}">
        <button type="submit" class="session-register">Register →</button>
      </form>
    </div>
    @empty
      <p style="color: var(--text-muted); padding: 2rem 0;">No sessions found for this day.</p>
    @endforelse
  </div>
</section>

@endsection
