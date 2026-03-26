@extends('layouts.app')
@section('title', 'AFDB Annual Meeting 2026 – Home')

@section('content')

  <!-- ──────────────── HERO ──────────────── -->
  <section class="hero">
    <div class="hero-bg"></div>

    <div class="hero-content">
      <div class="hero-badge">
        <div class="hero-badge-dot"></div>
        Annual Meetings 2026
      </div>

      <h1 class="hero-title">
        Building <em>Africa's</em><br>
        Future Together
      </h1>

      <p class="hero-subtitle">
        The African Development Bank Annual Meeting 2026 unites heads of state,
        ministers, investors, and development practitioners for five transformative
        days in Abidjan.
      </p>

      <div class="hero-date">
        <div class="hero-date-item">
          <label>Dates</label>
          <span>25 – 29 May 2026</span>
        </div>
        <div class="hero-date-item">
          <label>Venue</label>
          <span>CICG · Abidjan, Côte d'Ivoire</span>
        </div>
        <div class="hero-date-item">
          <label>Edition</label>
          <span>61st Annual Meeting</span>
        </div>
      </div>

      <div class="hero-btns">
        <a href="{{ route('sessions') }}" class="btn-primary">View Sessions</a>
        <a href="{{ route('qa') }}"       class="btn-outline">Knowledge Challenge</a>
      </div>
    </div>

    <div class="hero-stats">
      <div class="hero-stat">
        <div class="hero-stat-num">3,500+</div>
        <div class="hero-stat-label">Participants</div>
      </div>
      <div class="hero-stat">
        <div class="hero-stat-num">81</div>
        <div class="hero-stat-label">Member Countries</div>
      </div>
      <div class="hero-stat">
        <div class="hero-stat-num">48</div>
        <div class="hero-stat-label">Sessions</div>
      </div>
      <div class="hero-stat">
        <div class="hero-stat-num">$12.4B</div>
        <div class="hero-stat-label">2026 Approvals</div>
      </div>
    </div>
  </section>

  <!-- ──────────────── FEATURED SESSIONS ──────────────── -->
  <section class="section section-mid">
    <div class="section-header-row">
      <div>
        <div class="section-label">Programme Highlights</div>
        <h2 class="section-title">Upcoming Sessions</h2>
        <p class="section-desc">Opening day programme at a glance.</p>
      </div>
      <a href="{{ route('sessions') }}" class="btn-outline btn-sm">View Full Schedule →</a>
    </div>

    <div class="programme-list">
      @foreach($featuredSessions as $session)
      <div class="programme-item animate-on-scroll">
        <div class="programme-time">{{ $session->time_start }}</div>
        <div>
          <span class="session-type type-{{ $session->type }}">
            {{ ucfirst($session->type) }}
          </span>
          <div class="programme-title">{{ $session->title }}</div>
          <div class="programme-meta">🎤 {{ $session->speaker }} &nbsp;·&nbsp; 📍 {{ $session->room }}</div>
        </div>
        <a href="{{ route('sessions') }}" class="session-register">Register →</a>
      </div>
      @endforeach
    </div>
  </section>

  <!-- ──────────────── FEATURED SPEAKERS ──────────────── -->
  <section class="section section-dark">
    <div class="section-header-row">
      <div>
        <div class="section-label">Distinguished Voices</div>
        <h2 class="section-title">Featured Speakers</h2>
        <p class="section-desc">Leaders from across Africa and the global development community.</p>
      </div>
      <a href="{{ route('speakers') }}" class="btn-outline btn-sm">All Speakers →</a>
    </div>

    <div class="speakers-grid">
      @foreach($featuredSpeakers as $speaker)
      <div class="speaker-card animate-on-scroll">
        <div class="speaker-avatar" style="background: {{ $speaker->avatar_bg ?? 'rgba(200,168,75,0.1)' }}">
          {{ $speaker->initials }}
        </div>
        <div class="speaker-name">{{ $speaker->name }}</div>
        <div class="speaker-title">{{ $speaker->title }}</div>
        <div class="speaker-country">{{ $speaker->country_flag }} {{ $speaker->country }}</div>
      </div>
      @endforeach
    </div>
  </section>

  <!-- ──────────────── ABOUT STRIP ──────────────── -->
  <section class="section section-alt">
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center;">
      <div>
        <div class="section-label">About the Meeting</div>
        <h2 class="section-title">Where Africa's<br>Development Agenda<br>is Shaped</h2>
        <p class="section-desc" style="max-width:100%; margin-bottom: 2rem;">
          Every year, the African Development Bank Group convenes the continent's
          brightest minds, decision-makers, and financial innovators to chart the
          course of Africa's socio-economic transformation. The 2026 edition focuses
          on climate resilience, infrastructure financing, and digital inclusion.
        </p>
        <a href="{{ route('map') }}" class="btn-outline btn-sm">Explore Africa Map →</a>
      </div>
      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
        <div class="admin-card" style="margin-bottom:0">
          <div style="font-size: 2rem; margin-bottom: 0.5rem;">🌍</div>
          <div style="font-weight:600; margin-bottom: 4px;">54 Nations</div>
          <div style="font-size:13px; color:var(--text-muted);">African member countries represented</div>
        </div>
        <div class="admin-card" style="margin-bottom:0; border-color: rgba(200,168,75,0.2);">
          <div style="font-size: 2rem; margin-bottom: 0.5rem;">💰</div>
          <div style="font-weight:600; margin-bottom: 4px; color: var(--gold);">$12.4B</div>
          <div style="font-size:13px; color:var(--text-muted);">In approved development financing</div>
        </div>
        <div class="admin-card" style="margin-bottom:0; border-color: rgba(0,180,160,0.2);">
          <div style="font-size: 2rem; margin-bottom: 0.5rem;">📋</div>
          <div style="font-weight:600; margin-bottom: 4px; color: var(--teal-light);">48 Sessions</div>
          <div style="font-size:13px; color:var(--text-muted);">Panels, workshops, and keynotes</div>
        </div>
        <div class="admin-card" style="margin-bottom:0;">
          <div style="font-size: 2rem; margin-bottom: 0.5rem;">🤝</div>
          <div style="font-weight:600; margin-bottom: 4px;">3,500+</div>
          <div style="font-size:13px; color:var(--text-muted);">Registered participants worldwide</div>
        </div>
      </div>
    </div>
  </section>

@endsection
