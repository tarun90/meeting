@extends('layouts.app')
@section('title', 'Speakers – Admin – AFDB 2026')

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
    <div class="admin-header" style="display:flex; align-items:center; justify-content:space-between;">
      <div>
        <div class="admin-title">Speaker Management</div>
        <div class="admin-subtitle">Add and manage speakers and their session assignments.</div>
      </div>
      <a href="{{ route('admin.speakers.create') }}" class="btn-primary" style="font-size:14px; padding:10px 22px;">+ Add Speaker</a>
    </div>

    @if(session('success'))
      <div class="flash flash-success">{{ session('success') }}</div>
    @endif

    <div class="admin-card">
      <div class="table-wrap">
        <table>
          <thead>
            <tr><th>Name</th><th>Title</th><th>Country</th><th>Actions</th></tr>
          </thead>
          <tbody>
            @foreach($speakers as $speaker)
            <tr>
              <td style="font-weight:500">
                <div style="display:flex; align-items:center; gap:10px;">
                  <div class="speaker-avatar" style="width:32px;height:32px;font-size:11px;background:{{ $speaker->avatar_bg ?? 'rgba(200,168,75,0.1)' }}">
                    {{ $speaker->initials }}
                  </div>
                  {{ $speaker->name }}
                </div>
              </td>
              <td style="color:var(--text-muted)">{{ $speaker->title }}</td>
              <td>{{ $speaker->country_flag }} {{ $speaker->country }}</td>
              <td>
                <a href="{{ route('admin.speakers.edit', $speaker) }}" class="action-btn action-edit">Edit</a>
                <form method="POST" action="{{ route('admin.speakers.destroy', $speaker) }}" style="display:inline"
                      onsubmit="return confirm('Remove this speaker?')">
                  @csrf @method('DELETE')
                  <button type="submit" class="action-btn action-del">Remove</button>
                </form>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </main>
</div>

@endsection
