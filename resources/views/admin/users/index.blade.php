@extends('layouts.app')
@section('title', 'User Registrations – Admin – AFDB 2026')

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
    <a href="{{ route('admin.users') }}"     class="sidebar-link active"><span class="sidebar-icon">👥</span> User Responses</a>
    <div class="sidebar-section-label">Content</div>
    <a href="{{ route('admin.speakers') }}"  class="sidebar-link"><span class="sidebar-icon">🎤</span> Speakers</a>
    <div class="sidebar-section-label">Settings</div>
    <a href="{{ route('home') }}" class="sidebar-link"><span class="sidebar-icon">↩</span> Back to Site</a>
  </aside>

  <main class="admin-main">
    <div class="admin-header">
      <div class="admin-title">User Registrations</div>
      <div class="admin-subtitle">All session registration submissions from participants.</div>
    </div>

    <div class="admin-card">
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>#</th>
              <th>Name</th>
              <th>Email</th>
              <th>Session</th>
              <th>Day</th>
              <th>Registered</th>
            </tr>
          </thead>
          <tbody>
            @forelse($registrations as $reg)
            <tr>
              <td style="color:var(--text-muted)">{{ $reg->id }}</td>
              <td style="font-weight:500">{{ $reg->name ?? '—' }}</td>
              <td style="color:var(--text-muted)">{{ $reg->email ?? '—' }}</td>
              <td>{{ $reg->session ? Str::limit($reg->session->title, 45) : '—' }}</td>
              <td>
                @if($reg->session)
                  <span class="badge badge-teal">{{ strtoupper($reg->session->day) }}</span>
                @endif
              </td>
              <td style="color:var(--text-muted); white-space:nowrap">
                {{ $reg->created_at->format('d M H:i') }}
              </td>
            </tr>
            @empty
              <tr><td colspan="6" style="text-align:center; color:var(--text-muted); padding:2rem">No registrations yet.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <div style="margin-top:1.5rem;">{{ $registrations->links() }}</div>
    </div>
  </main>
</div>

@endsection
