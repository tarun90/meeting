@extends('layouts.guest')
@section('title', 'Welcome | 2026 Annual Meetings')

@section('content')
  <section class="section section-light">
    <div class="am-container">
      <div class="am-topic-grid" style="grid-template-columns: 1fr;">
        <div class="am-topic-card" style="cursor: default;">
          <h3>Welcome</h3>
          <p>
            Access the 2026 Annual Meetings platform to view programme information,
            speakers, travel guidance, and knowledge events.
          </p>
          <a href="{{ route('login') }}" class="btn-primary" style="margin-top: 1rem;">Login</a>
        </div>
      </div>
    </div>
  </section>
@endsection
