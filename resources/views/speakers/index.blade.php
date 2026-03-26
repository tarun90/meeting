@extends('layouts.app')
@section('title', 'Speakers – AFDB Annual Meeting 2026')

@section('content')

<section class="section section-dark">
  <div class="section-label">Speakers 2026</div>
  <h2 class="section-title">Our Speakers</h2>
  <p class="section-desc" style="margin-bottom: 2.5rem;">
    Distinguished voices from across Africa and the global development community.
  </p>

  <div class="speakers-grid">
    @foreach($speakers as $speaker)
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

@endsection
