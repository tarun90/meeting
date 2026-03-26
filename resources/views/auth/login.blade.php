@extends('layouts.app')
@section('title', 'Login – AFDB Annual Meeting 2026')

@section('content')

<section class="section section-dark" style="min-height: calc(100vh - 64px); display:flex; align-items:center; justify-content:center;">
  <div style="width:100%; max-width:440px;">

    <div style="text-align:center; margin-bottom:2.5rem;">
      <div style="width:56px;height:56px;background:linear-gradient(135deg,var(--gold),var(--gold-dark));border-radius:12px;display:flex;align-items:center;justify-content:center;font-family:'Playfair Display',serif;font-size:22px;font-weight:700;color:var(--navy);margin:0 auto 1rem;">AB</div>
      <h1 style="font-family:'Playfair Display',serif;font-size:1.8rem;color:var(--white);margin-bottom:0.4rem;">Welcome Back</h1>
      <p style="font-size:14px;color:var(--text-muted);">Sign in to your AFDB 2026 account</p>
    </div>

    <div class="admin-card">
      @if($errors->any())
        <div class="flash flash-error" style="margin-bottom:1.5rem;">
          @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
        </div>
      @endif

      <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="form-field">
          <label class="form-label">Email Address</label>
          <input type="email" name="email" class="form-input"
                 value="{{ old('email') }}" placeholder="you@example.com" required autofocus>
        </div>
        <div class="form-field">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-input"
                 placeholder="••••••••" required>
        </div>
        <div style="display:flex; align-items:center; gap:8px; margin-bottom:1.5rem;">
          <input type="checkbox" name="remember" id="remember"
                 style="accent-color:var(--gold); width:15px; height:15px;">
          <label for="remember" style="font-size:13px; color:var(--text-muted); cursor:pointer;">Remember me</label>
        </div>
        <button type="submit" class="btn-primary w-100">Sign In</button>
      </form>

      <p style="text-align:center; margin-top:1.5rem; font-size:13px; color:var(--text-muted);">
        Don't have an account?
        <a href="{{ route('register') }}" style="color:var(--gold);">Register here</a>
      </p>
    </div>

    <p style="text-align:center; margin-top:1rem; font-size:12px; color:var(--text-muted);">
      Admin demo: <span style="color:var(--gold)">admin@afdb2026.org</span> / AfDB2026!
    </p>
  </div>
</section>

@endsection
