@extends('layouts.app')
@section('title', '2026 Annual Meetings | African Development Bank')

@section('content')
  <section class="am-hero">
    <div class="am-container">
      <div class="am-breadcrumb"><a href="{{ route('home') }}">Home</a> <span>›</span> 2026 Annual Meetings</div>
      <div class="am-hero-grid">
        <div>
          <h1 class="am-title">2026 Annual Meetings</h1>
          <div class="am-date">26/01/2026</div>
          <h2 class="am-subtitle">Mobilising Africa's Development Financing at Scale in a Multi-Polar World</h2>
          <p class="am-summary">
            The 61st Annual Meeting of the Board of Governors of the African Development Bank and the
            52nd Meeting of the Board of Governors of the African Development Fund will take place at the
            Kintele International Conference Center from 25 to 29 May 2026.
          </p>
          <div class="am-hero-actions">
            <a href="{{ route('sessions') }}" class="btn-primary">Programme</a>
            <a href="{{ route('qa') }}" class="btn-outline">Knowledge events</a>
          </div>
        </div>
        <div class="am-banner-wrap">
          <img src="https://am.afdb.org/sites/default/files/2026am-blue-bann-web-en.jpg" alt="AfDB 2026 Annual Meetings Banner" class="am-banner-img">
        </div>
      </div>
    </div>
  </section>

  <section class="section section-light">
    <div class="am-container">
      <div class="section-header-row">
        <div>
          <div class="section-label">Topic Explorer</div>
          <h2 class="section-title">About the 2026 Annual Meetings</h2>
        </div>
      </div>

      <div class="am-topic-grid">
        <a href="{{ route('sessions') }}" class="am-topic-card">
          <h3>Programme</h3>
          <p>Explore the meetings schedule and key sessions.</p>
        </a>
        <a href="{{ route('qa') }}" class="am-topic-card">
          <h3>Knowledge events</h3>
          <p>Follow high-level conversations shaping Africa's development path.</p>
        </a>
        <a href="{{ route('map') }}" class="am-topic-card">
          <h3>Your stay</h3>
          <p>Find practical information for travel and local orientation.</p>
        </a>
        <a href="{{ route('speakers') }}" class="am-topic-card">
          <h3>2026 Speakers</h3>
          <p>Meet the voices leading discussions across the Annual Meetings.</p>
        </a>
      </div>
    </div>
  </section>

  <section class="section section-mid">
    <div class="am-container">
      <div class="section-header-row">
        <div>
          <div class="section-label">Programme Highlights</div>
          <h2 class="section-title">Upcoming Sessions</h2>
        </div>
        <a href="{{ route('sessions') }}" class="btn-outline btn-sm">View full schedule</a>
      </div>

      <div class="programme-list">
        @foreach($featuredSessions as $session)
          <div class="programme-item animate-on-scroll">
            <div class="programme-time">{{ $session->time_start }}</div>
            <div>
              <span class="session-type type-{{ $session->type }}">{{ ucfirst($session->type) }}</span>
              <div class="programme-title">{{ $session->title }}</div>
              <div class="programme-meta">🎤 {{ $session->speaker }} · 📍 {{ $session->room }}</div>
            </div>
            <a href="{{ route('sessions') }}" class="session-action">Details</a>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  <section class="section section-light">
    <div class="am-container">
      <div class="section-header-row">
        <div>
          <div class="section-label">2026 Speakers</div>
          <h2 class="section-title">Featured Voices</h2>
        </div>
        <a href="{{ route('speakers') }}" class="btn-outline btn-sm">All speakers</a>
      </div>

      <div class="speakers-grid">
        @foreach($featuredSpeakers as $speaker)
          <div class="speaker-card animate-on-scroll">
            <div class="speaker-avatar" style="background: {{ $speaker->avatar_bg ?? 'rgba(0,104,38,0.12)' }}">
              {{ $speaker->initials }}
            </div>
            <div class="speaker-name">{{ $speaker->name }}</div>
            <div class="speaker-title">{{ $speaker->title }}</div>
            <div class="speaker-country">{{ $speaker->country_flag }} {{ $speaker->country }}</div>
          </div>
        @endforeach
      </div>
    </div>
  </section>
@endsection
