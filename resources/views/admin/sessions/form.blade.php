@extends('layouts.app')
@section('title', ($session->exists ? 'Edit' : 'New') . ' Session – Admin – AFDB 2026')

@section('content')

<div class="admin-layout">
  <aside class="admin-sidebar">
    <div style="padding: 0 1.25rem 1rem; border-bottom: 1px solid rgba(255,255,255,0.06); margin-bottom: 0.5rem;">
      <div style="font-size: 12px; color: var(--text-muted);">Logged in as</div>
      <div style="font-size: 14px; color: var(--white); font-weight: 500; margin-top: 2px;">{{ auth()->user()->name }}</div>
      <span class="badge badge-gold" style="margin-top: 4px;">Super Admin</span>
    </div>
    <div class="sidebar-section-label">Overview</div>
    <a href="{{ route('admin.dashboard') }}" class="sidebar-link"><span class="sidebar-icon">📊</span> Dashboard</a>
    <a href="{{ route('admin.sessions') }}"  class="sidebar-link active"><span class="sidebar-icon">📅</span> Sessions</a>
    <a href="{{ route('admin.qa') }}"        class="sidebar-link"><span class="sidebar-icon">❓</span> Q&amp;A / MCQ</a>
    <a href="{{ route('admin.users') }}"     class="sidebar-link"><span class="sidebar-icon">👥</span> User Responses</a>
    <div class="sidebar-section-label">Content</div>
    <a href="{{ route('admin.speakers') }}"  class="sidebar-link"><span class="sidebar-icon">🎤</span> Speakers</a>
    <div class="sidebar-section-label">Settings</div>
    <a href="{{ route('home') }}" class="sidebar-link"><span class="sidebar-icon">↩</span> Back to Site</a>
  </aside>

  <main class="admin-main">
    <div class="admin-header">
      <div class="admin-title">{{ $session->exists ? 'Edit Session' : 'New Session' }}</div>
      <div class="admin-subtitle"><a href="{{ route('admin.sessions') }}" style="color:var(--gold)">← Back to Sessions</a></div>
    </div>

    <div class="admin-card" style="max-width: 700px;">
      <form method="POST" action="{{ $session->exists ? route('admin.sessions.update', $session) : route('admin.sessions.store') }}">
        @csrf
        @if($session->exists) @method('PUT') @endif

        @if($errors->any())
          <div class="flash flash-error" style="margin-bottom:1.5rem;">
            @foreach($errors->all() as $e) <div>{{ $e }}</div> @endforeach
          </div>
        @endif

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem;">
          <div class="form-field">
            <label class="form-label">Session Title *</label>
            <input type="text" name="title" class="form-input" value="{{ old('title', $session->title) }}" required>
          </div>
          <div class="form-field">
            <label class="form-label">Speaker *</label>
            <input type="text" name="speaker" class="form-input" value="{{ old('speaker', $session->speaker) }}" required>
          </div>
          <div class="form-field">
            <label class="form-label">Day *</label>
            <select name="day" class="form-input" required>
              @foreach(['may25'=>'May 25','may26'=>'May 26','may27'=>'May 27','may28'=>'May 28','may29'=>'May 29'] as $val => $label)
                <option value="{{ $val }}" {{ old('day', $session->day) == $val ? 'selected' : '' }}>{{ $label }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-field">
            <label class="form-label">Session Type *</label>
            <select name="type" class="form-input" required>
              @foreach(['keynote','panel','workshop','breakout'] as $t)
                <option value="{{ $t }}" {{ old('type', $session->type) == $t ? 'selected' : '' }}>{{ ucfirst($t) }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-field">
            <label class="form-label">Start Time *</label>
            <input type="time" name="time_start" class="form-input" value="{{ old('time_start', $session->time_start) }}" required>
          </div>
          <div class="form-field">
            <label class="form-label">End Time *</label>
            <input type="time" name="time_end" class="form-input" value="{{ old('time_end', $session->time_end) }}" required>
          </div>
          <div class="form-field" style="grid-column: 1 / -1;">
            <label class="form-label">Room / Venue *</label>
            <input type="text" name="room" class="form-input" value="{{ old('room', $session->room) }}" required>
          </div>
        </div>

        <div style="display:flex; gap:1rem; margin-top:1.5rem;">
          <button type="submit" class="btn-primary">{{ $session->exists ? 'Update Session' : 'Create Session' }}</button>
          <a href="{{ route('admin.sessions') }}" class="btn-outline">Cancel</a>
        </div>
      </form>
    </div>
  </main>
</div>

@endsection
