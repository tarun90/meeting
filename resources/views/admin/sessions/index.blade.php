@extends('layouts.app')
@section('title', 'Sessions – Admin – AFDB 2026')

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
    <div class="admin-header" style="display:flex; align-items:center; justify-content:space-between;">
      <div>
        <div class="admin-title">Sessions</div>
        <div class="admin-subtitle">Manage all event sessions across five days.</div>
      </div>
      <a href="{{ route('admin.sessions.create') }}" class="btn-primary" style="font-size:14px; padding:10px 22px;">+ Add Session</a>
    </div>

    @if(session('success'))
      <div class="flash flash-success">{{ session('success') }}</div>
    @endif

    <div class="admin-card">
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Day</th><th>Time</th><th>Title</th><th>Speaker</th><th>Room</th><th>Type</th><th>Registered</th><th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($sessions as $session)
            <tr>
              <td style="color:var(--text-muted)">{{ strtoupper($session->day) }}</td>
              <td style="color:var(--gold)">{{ $session->time_start }}</td>
              <td>{{ Str::limit($session->title, 40) }}</td>
              <td>{{ $session->speaker }}</td>
              <td style="color:var(--text-muted)">{{ $session->room }}</td>
              <td><span class="session-type type-{{ $session->type }}">{{ ucfirst($session->type) }}</span></td>
              <td>{{ $session->responses }}</td>
              <td>
                <a href="{{ route('admin.sessions.edit', $session) }}" class="action-btn action-edit">Edit</a>
                <form method="POST" action="{{ route('admin.sessions.destroy', $session) }}" style="display:inline"
                      onsubmit="return confirm('Delete this session?')">
                  @csrf @method('DELETE')
                  <button type="submit" class="action-btn action-del">Delete</button>
                </form>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <div style="margin-top: 1.5rem;">{{ $sessions->links() }}</div>
    </div>
  </main>
</div>

@endsection
