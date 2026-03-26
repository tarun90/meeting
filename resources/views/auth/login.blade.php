@extends('layouts.app')
@section('title', 'Login | 2026 Annual Meetings')

@section('content')
<section class="section section-light am-auth-page">
  <div class="am-container">
    <div class="am-auth-card">
      <img src="https://am.afdb.org/sites/default/files/afdb_logo.png" alt="African Development Bank Group logo" class="am-auth-logo">
      <h1 class="am-auth-title">Login</h1>
      <p class="am-auth-subtitle">Sign in to access the 2026 Annual Meetings platform.</p>

      @if($errors->any())
        <div class="flash flash-error" style="margin-bottom:1rem;">
          @foreach($errors->all() as $e)
            <div>{{ $e }}</div>
          @endforeach
        </div>
      @endif

      <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="form-field">
          <label class="form-label" for="email">Email Address</label>
          <input id="email" type="email" name="email" class="form-input" value="{{ old('email') }}" placeholder="you@example.com" required autofocus>
        </div>
        <div class="form-field">
          <label class="form-label" for="password">Password</label>
          <input id="password" type="password" name="password" class="form-input" placeholder="••••••••" required>
        </div>
        <div style="display:flex; align-items:center; gap:8px; margin: 0 0 1rem;">
          <input id="remember" type="checkbox" name="remember" style="accent-color: var(--am-green); width:15px; height:15px;">
          <label for="remember" style="font-size:13px; color:#555; cursor:pointer;">Remember me</label>
        </div>
        <button type="submit" class="btn-primary w-100">Login</button>
      </form>
    </div>
  </div>
</section>
@endsection
