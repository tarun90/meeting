<div style="display:flex; align-items:center; gap:6px; flex-wrap:wrap;">
  {{-- Previous --}}
  @if ($paginator->onFirstPage())
    <span style="padding:6px 12px; border-radius:6px; font-size:13px; color:var(--text-muted); border:1px solid rgba(255,255,255,0.06);">‹ Prev</span>
  @else
    <a href="{{ $paginator->previousPageUrl() }}" style="padding:6px 12px; border-radius:6px; font-size:13px; color:var(--gold); border:1px solid rgba(200,168,75,0.25); text-decoration:none;">‹ Prev</a>
  @endif

  {{-- Pages --}}
  @foreach ($elements as $element)
    @if (is_string($element))
      <span style="color:var(--text-muted); font-size:13px;">…</span>
    @endif
    @if (is_array($element))
      @foreach ($element as $page => $url)
        @if ($page == $paginator->currentPage())
          <span style="padding:6px 12px; border-radius:6px; font-size:13px; background:var(--gold); color:var(--navy); font-weight:600;">{{ $page }}</span>
        @else
          <a href="{{ $url }}" style="padding:6px 12px; border-radius:6px; font-size:13px; color:rgba(255,255,255,0.6); border:1px solid rgba(255,255,255,0.08); text-decoration:none;">{{ $page }}</a>
        @endif
      @endforeach
    @endif
  @endforeach

  {{-- Next --}}
  @if ($paginator->hasMorePages())
    <a href="{{ $paginator->nextPageUrl() }}" style="padding:6px 12px; border-radius:6px; font-size:13px; color:var(--gold); border:1px solid rgba(200,168,75,0.25); text-decoration:none;">Next ›</a>
  @else
    <span style="padding:6px 12px; border-radius:6px; font-size:13px; color:var(--text-muted); border:1px solid rgba(255,255,255,0.06);">Next ›</span>
  @endif
</div>
