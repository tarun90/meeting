@extends('layouts.app')
@section('title', ($speaker->exists ? 'Edit' : 'New') . ' Speaker – Admin – AFDB 2026')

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
    <a href="{{ route('admin.sessions') }}"  class="sidebar-link"><span class="sidebar-icon">📅</span> Sessions</a>
    <a href="{{ route('admin.qa') }}"        class="sidebar-link"><span class="sidebar-icon">❓</span> Q&amp;A / MCQ</a>
    <a href="{{ route('admin.users') }}"     class="sidebar-link"><span class="sidebar-icon">👥</span> User Responses</a>
    <div class="sidebar-section-label">Content</div>
    <a href="{{ route('admin.speakers') }}"  class="sidebar-link active"><span class="sidebar-icon">🎤</span> Speakers</a>
    <div class="sidebar-section-label">Settings</div>
    <a href="{{ route('home') }}" class="sidebar-link"><span class="sidebar-icon">↩</span> Back to Site</a>
  </aside>

  <main class="admin-main">
    <div class="admin-header">
      <div class="admin-title">{{ $speaker->exists ? 'Edit Speaker' : 'Add New Speaker' }}</div>
      <div class="admin-subtitle"><a href="{{ route('admin.speakers') }}" style="color:var(--gold)">← Back to Speakers</a></div>
    </div>

    <div class="admin-card" style="max-width: 620px;">
      <form method="POST" action="{{ $speaker->exists ? route('admin.speakers.update', $speaker) : route('admin.speakers.store') }}">
        @csrf
        @if($speaker->exists) @method('PUT') @endif

        @if($errors->any())
          <div class="flash flash-error" style="margin-bottom:1.5rem;">
            @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
          </div>
        @endif

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem;">
          <div class="form-field" style="grid-column: 1 / -1;">
            <label class="form-label">Full Name *</label>
            <input type="text" name="name" class="form-input"
                   value="{{ old('name', $speaker->name) }}"
                   placeholder="e.g. Dr. Akinwumi Adesina" required>
          </div>
          <div class="form-field" style="grid-column: 1 / -1;">
            <label class="form-label">Title / Role *</label>
            <input type="text" name="title" class="form-input"
                   value="{{ old('title', $speaker->title) }}"
                   placeholder="e.g. President, African Development Bank Group" required>
          </div>
          <div class="form-field">
            <label class="form-label">Country *</label>
            <input type="text" name="country" class="form-input"
                   value="{{ old('country', $speaker->country) }}"
                   placeholder="e.g. Côte d'Ivoire" required>
          </div>
          <div class="form-field">
            <label class="form-label">Country Flag Emoji</label>
            <input type="text" name="country_flag" class="form-input"
                   value="{{ old('country_flag', $speaker->country_flag) }}"
                   placeholder="e.g. 🇨🇮">
          </div>
          <div class="form-field">
            <label class="form-label">Avatar Background (CSS color)</label>
            <input type="text" name="avatar_bg" class="form-input"
                   value="{{ old('avatar_bg', $speaker->avatar_bg ?? 'rgba(200,168,75,0.1)') }}"
                   placeholder="e.g. rgba(200,168,75,0.1)">
          </div>
          <div class="form-field">
            <label class="form-label">Sort Order</label>
            <input type="number" name="sort_order" class="form-input"
                   value="{{ old('sort_order', $speaker->sort_order ?? 99) }}"
                   min="1" max="999">
          </div>
        </div>

        <div style="display:flex; gap:1rem; margin-top:1.5rem;">
          <button type="submit" class="btn-primary">
            {{ $speaker->exists ? 'Update Speaker' : 'Add Speaker' }}
          </button>
          <a href="{{ route('admin.speakers') }}" class="btn-outline">Cancel</a>
        </div>
      </form>
    </div>
  </main>
</div>

@endsection
