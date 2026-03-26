@extends('layouts.app')
@section('title', 'Q&A Responses – Admin – AFDB 2026')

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
    <a href="{{ route('admin.qa') }}"        class="sidebar-link active"><span class="sidebar-icon">❓</span> Q&amp;A / MCQ</a>
    <a href="{{ route('admin.users') }}"     class="sidebar-link"><span class="sidebar-icon">👥</span> User Responses</a>
    <div class="sidebar-section-label">Content</div>
    <a href="{{ route('admin.speakers') }}"  class="sidebar-link"><span class="sidebar-icon">🎤</span> Speakers</a>
    <div class="sidebar-section-label">Settings</div>
    <a href="{{ route('home') }}" class="sidebar-link"><span class="sidebar-icon">↩</span> Back to Site</a>
  </aside>

  <main class="admin-main">
    <div class="admin-header">
      <div class="admin-title">Q&amp;A / MCQ Responses</div>
      <div class="admin-subtitle">All knowledge challenge submissions from participants.</div>
    </div>

    <!-- Stats Row -->
    <div class="stats-row" style="grid-template-columns: repeat(3,1fr); margin-bottom:2rem;">
      <div class="stat-card">
        <div class="stat-card-label">Total Submissions</div>
        <div class="stat-card-num">{{ number_format($stats['total']) }}</div>
      </div>
      <div class="stat-card">
        <div class="stat-card-label">Correct Answers</div>
        <div class="stat-card-num" style="color:var(--teal-light)">{{ number_format($stats['correct']) }}</div>
        <div class="stat-card-change change-up">
          {{ $stats['total'] > 0 ? round(($stats['correct'] / $stats['total']) * 100) : 0 }}% accuracy
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-card-label">Unique Participants</div>
        <div class="stat-card-num">{{ number_format($stats['unique']) }}</div>
      </div>
    </div>

    <div class="admin-card">
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>#</th>
              <th>Name</th>
              <th>Email</th>
              <th>Organisation</th>
              <th>Question</th>
              <th>Answer</th>
              <th>Result</th>
              <th>Submitted</th>
            </tr>
          </thead>
          <tbody>
            @foreach($responses as $r)
            <tr>
              <td style="color:var(--text-muted)">{{ $r->id }}</td>
              <td style="font-weight:500">{{ $r->name }}</td>
              <td style="color:var(--text-muted)">{{ $r->email }}</td>
              <td style="color:var(--text-muted)">{{ $r->organisation ?: '—' }}</td>
              <td>Q{{ $r->question_index + 1 }}</td>
              <td>Option {{ chr(65 + $r->selected_option) }}</td>
              <td>
                @if($r->correct)
                  <span class="badge badge-teal">✓ Correct</span>
                @else
                  <span class="badge badge-red">✗ Wrong</span>
                @endif
              </td>
              <td style="color:var(--text-muted); white-space:nowrap">
                {{ $r->created_at->format('d M H:i') }}
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <div style="margin-top:1.5rem;">{{ $responses->links() }}</div>
    </div>
  </main>
</div>

@endsection
