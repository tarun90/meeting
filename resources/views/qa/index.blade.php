@extends('layouts.app')
@section('title', 'Knowledge Challenge – AFDB Annual Meeting 2026')

@section('content')

<section class="section section-dark">
  <div class="section-label">Live Participation</div>
  <h2 class="section-title">Knowledge Challenge</h2>
  <p class="section-desc" style="margin-bottom: 3rem;">
    Test your knowledge about African development. Submit your answers to participate.
  </p>

  <!-- Q&A Widget — driven by afdb.js AfdbQA module -->
  <div class="qa-container" id="qa-container">
    <!-- Rendered by JavaScript AfdbQA.render() -->
  </div>
</section>

<!-- ── Register Answer Modal ── -->
<div class="form-overlay" id="form-overlay">
  <div class="form-card">
    <div class="form-title">Register Your Answer</div>
    <div class="form-sub">Enter your details to submit your response and be counted.</div>
    <div class="form-field">
      <label class="form-label">Full Name *</label>
      <input type="text" class="form-input" placeholder="e.g. Kwame Asante" id="form-name">
    </div>
    <div class="form-field">
      <label class="form-label">Email Address *</label>
      <input type="email" class="form-input" placeholder="e.g. kwame@example.com" id="form-email">
    </div>
    <div class="form-field">
      <label class="form-label">Organisation (Optional)</label>
      <input type="text" class="form-input" placeholder="e.g. African Development Bank" id="form-org">
    </div>
    <div style="display:flex; gap:1rem; margin-top:1.5rem;">
      <button class="btn-primary" style="flex:1" onclick="AfdbQA.submitForm()">Submit Response</button>
      <button class="btn-outline" style="flex:0 0 auto; padding:14px 20px;" onclick="AfdbQA.closeForm()">Cancel</button>
    </div>
  </div>
</div>

@endsection
