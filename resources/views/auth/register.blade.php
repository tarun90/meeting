@extends('layouts.app')
@section('title', 'Account Access – 2026 Annual Meetings')

@section('content')
<section class="section section-light">
  <div class="am-container">
    <div class="am-auth-card">
      <img src="https://am.afdb.org/sites/default/files/afdb_logo.png" alt="African Development Bank Group logo" class="am-auth-logo">
      <h1 class="am-auth-title">Account Access</h1>
      <p class="am-auth-subtitle">Self-service account creation is unavailable on this interface.</p>
      <a href="{{ route('login') }}" class="btn-primary">Go to Login</a>
    </div>
  </div>
</section>
@endsection
