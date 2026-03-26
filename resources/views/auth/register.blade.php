@extends('layouts.app')
@section('title', 'Register – AFDB Annual Meeting 2026')

@section('content')

<section class="section section-dark" style="min-height: calc(100vh - 64px); display:flex; align-items:center; justify-content:center;">
  <div style="width:100%; max-width:440px;">

    <div style="text-align:center; margin-bottom:2.5rem;">
      <div style="width:56px;height:56px;background:linear-gradient(135deg,var(--gold),var(--gold-dark));border-radius:12px;display:flex;align-items:center;justify-content:center;font-family:'Playfair Display',serif;font-size:22px;font-weight:700;color:var(--navy);margin:0 auto 1rem;">AB</div>
      <h1 style="font-family:'Playfair Display',serif;font-size:1.8rem;color:var(--white);margin-bottom:0.4rem;">Create Account</h1>
      <p style="font-size:14px;color:var(--text-muted);">Register for AFDB Annual Meeting 2026</p>
    </div>

    <div class="admin-card">
      @if($errors->any())
        <div class="flash flash-error" style="margin-bottom:1.5rem;">
          @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
        </div>
      @endif

      <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="form-field">
          <label class="form-label">Full Name *</label>
          <input type="text" name="name" class="form-input"
                 value="{{ old('name') }}" placeholder="e.g. Kwame Asante" required autofocus>
        </div>
        <div class="form-field">
          <label class="form-label">Email Address *</label>
          <input type="email" name="email" class="form-input"
                 value="{{ old('email') }}" placeholder="you@example.com" required>
        </div>
        <div class="form-field">
          <label class="form-label">Password *</label>
          <input type="password" name="password" class="form-input"
                 placeholder="Min. 8 characters" required>
        </div>
        <div class="form-field">
          <label class="form-label">Confirm Password *</label>
          <input type="password" name="password_confirmation" class="form-input"
                 placeholder="Repeat password" required>
        </div>
        <button type="submit" class="btn-primary w-100" style="margin-top:0.5rem;">Create Account</button>
      </form>

      <p style="text-align:center; margin-top:1.5rem; font-size:13px; color:var(--text-muted);">
        Already have an account?
        <a href="{{ route('login') }}" style="color:var(--gold);">Sign in</a>
      </p>
    </div>
  </div>
</section>

@endsection
