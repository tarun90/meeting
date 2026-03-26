@extends('layouts.app')
@section('title', 'Africa Map – AFDB Annual Meeting 2026')

@section('content')

<section class="section section-dark">
  <div class="section-label">Continental Overview</div>
  <h2 class="section-title">Africa: Member Nations</h2>
  <p class="section-desc" style="margin-bottom: 2.5rem;">
    The African Development Bank serves all 54 sovereign nations of the African continent,
    plus 27 non-regional member countries.
  </p>

  <div class="map-info-panel">
    <!-- SVG Map -->
    <div class="map-container">
      <svg class="map-svg" viewBox="0 0 400 460" xmlns="http://www.w3.org/2000/svg" id="africa-map">
        <!-- North Africa -->
        <path class="country highlight" d="M60 30 L170 25 L175 80 L150 95 L130 90 L110 100 L80 95 L55 80 Z"
          data-country="Morocco & Maghreb" title="Morocco, Algeria, Tunisia, Libya"/>
        <path class="country" d="M175 25 L300 30 L295 85 L260 90 L230 100 L200 95 L175 80 Z"
          data-country="Egypt & Northeast" title="Egypt, Sudan"/>
        <!-- West Africa -->
        <path class="country" d="M30 100 L80 95 L110 100 L115 150 L100 180 L70 190 L40 175 L20 150 Z"
          data-country="West Africa North" title="Mauritania, Mali, Niger"/>
        <path class="country highlight" d="M20 150 L70 190 L80 220 L60 240 L30 230 L10 200 Z"
          data-country="Senegal, Gambia, Guinea" title="Senegal, Guinea"/>
        <path class="country" d="M60 240 L110 220 L120 260 L100 285 L70 280 L50 265 Z"
          data-country="Sierra Leone, Liberia" title="Sierra Leone, Liberia, Côte d'Ivoire"/>
        <path class="country highlight" d="M100 180 L150 170 L160 200 L140 230 L110 220 L80 220 Z"
          data-country="Côte d'Ivoire, Ghana" title="Côte d'Ivoire, Ghana"/>
        <path class="country" d="M150 170 L200 165 L210 200 L185 220 L160 200 Z"
          data-country="Nigeria region" title="Nigeria, Benin, Togo"/>
        <!-- Central Africa -->
        <path class="country" d="M115 150 L200 145 L200 165 L150 170 L115 160 Z"
          data-country="Burkina, Niger Chad" title="Burkina Faso, Niger, Chad"/>
        <path class="country highlight" d="M200 165 L250 160 L260 200 L240 230 L210 235 L185 220 L210 200 Z"
          data-country="Cameroon, CAR" title="Cameroon, Central African Republic"/>
        <path class="country" d="M185 220 L240 230 L245 290 L210 300 L180 285 L165 260 Z"
          data-country="DRC, Congo" title="Democratic Republic of Congo"/>
        <!-- East Africa -->
        <path class="country" d="M230 100 L295 85 L300 140 L280 160 L255 155 L250 130 Z"
          data-country="Ethiopia, Eritrea, Djibouti" title="Ethiopia, Eritrea"/>
        <path class="country highlight" d="M255 155 L295 140 L300 200 L275 220 L250 210 L245 180 Z"
          data-country="Kenya, Uganda, Tanzania" title="Kenya, Uganda, Rwanda"/>
        <path class="country" d="M245 180 L280 165 L290 220 L280 260 L250 270 L240 240 L250 210 Z"
          data-country="Tanzania, Mozambique" title="Tanzania"/>
        <!-- Southern Africa -->
        <path class="country" d="M165 260 L245 270 L250 320 L225 350 L190 355 L165 330 L155 295 Z"
          data-country="Zimbabwe, Mozambique, Zambia" title="Zambia, Zimbabwe, Mozambique"/>
        <path class="country highlight" d="M155 295 L225 350 L215 390 L185 405 L160 395 L145 360 Z"
          data-country="South Africa, Namibia, Botswana" title="South Africa, Botswana, Namibia"/>
        <path class="country" d="M110 220 L165 260 L155 295 L130 305 L105 280 Z"
          data-country="Angola, Gabon" title="Angola, Gabon, Equatorial Guinea"/>
        <path class="country" d="M250 320 L290 300 L295 350 L270 370 L245 355 L240 330 Z"
          data-country="Malawi, Madagascar" title="Malawi, Madagascar"/>
        <!-- Island nations -->
        <circle class="country" cx="350" cy="310" r="12" data-country="Madagascar"/>
        <circle class="country" cx="345" cy="250" r="7"  data-country="Comoros, Seychelles"/>
        <!-- Horn -->
        <path class="country" d="M280 200 L320 190 L325 230 L300 250 L280 240 Z"
          data-country="Somalia" title="Somalia"/>
        <!-- Region Labels -->
        <text x="110" y="60"  font-size="8" fill="rgba(200,168,75,0.7)" text-anchor="middle" font-family="DM Sans">N. Africa</text>
        <text x="240" y="60"  font-size="8" fill="rgba(200,168,75,0.7)" text-anchor="middle" font-family="DM Sans">Egypt</text>
        <text x="90"  y="205" font-size="7" fill="rgba(200,168,75,0.7)" text-anchor="middle" font-family="DM Sans">W. Africa</text>
        <text x="220" y="200" font-size="7" fill="rgba(200,168,75,0.7)" text-anchor="middle" font-family="DM Sans">Central</text>
        <text x="270" y="180" font-size="7" fill="rgba(200,168,75,0.7)" text-anchor="middle" font-family="DM Sans">E. Africa</text>
        <text x="185" y="335" font-size="7" fill="rgba(200,168,75,0.7)" text-anchor="middle" font-family="DM Sans">S. Africa</text>
        <!-- Host Pin -->
        <circle cx="95" cy="212" r="8" fill="var(--gold)" opacity="0.9"/>
        <text x="95" y="216" font-size="6" fill="#0A1628" text-anchor="middle" font-weight="bold" font-family="DM Sans">★</text>
        <text x="95" y="228" font-size="7" fill="var(--gold)" text-anchor="middle" font-family="DM Sans">Abidjan</text>
      </svg>
      <div class="map-legend">
        <div class="legend-item"><div class="legend-dot" style="background: rgba(200,168,75,0.5);"></div> Host Region (Côte d'Ivoire)</div>
        <div class="legend-item"><div class="legend-dot" style="background: rgba(0,180,160,0.4);"></div> Regional Member Countries</div>
        <div class="legend-item"><div class="legend-dot" style="background: var(--gold);"></div> ★ Host City – Abidjan</div>
      </div>
    </div>

    <!-- Side Panel -->
    <div>
      <div class="admin-card" style="margin-bottom: 1rem;">
        <div class="admin-card-title">Regional Representation</div>
        <div class="chart-bar-wrap">
          <div class="chart-bar-row">
            <div class="chart-bar-label">East Africa</div>
            <div class="chart-bar-track"><div class="chart-bar-fill" data-width="85%" style="width:85%; background: var(--teal);"></div></div>
            <div class="chart-bar-val">14</div>
          </div>
          <div class="chart-bar-row">
            <div class="chart-bar-label">West Africa</div>
            <div class="chart-bar-track"><div class="chart-bar-fill" data-width="90%" style="width:90%; background: var(--gold);"></div></div>
            <div class="chart-bar-val">15</div>
          </div>
          <div class="chart-bar-row">
            <div class="chart-bar-label">Central Africa</div>
            <div class="chart-bar-track"><div class="chart-bar-fill" data-width="60%" style="width:60%; background: #9CA3F5;"></div></div>
            <div class="chart-bar-val">10</div>
          </div>
          <div class="chart-bar-row">
            <div class="chart-bar-label">North Africa</div>
            <div class="chart-bar-track"><div class="chart-bar-fill" data-width="36%" style="width:36%; background: var(--teal-light);"></div></div>
            <div class="chart-bar-val">6</div>
          </div>
          <div class="chart-bar-row">
            <div class="chart-bar-label">Southern Africa</div>
            <div class="chart-bar-track"><div class="chart-bar-fill" data-width="54%" style="width:54%; background: #ED93B1;"></div></div>
            <div class="chart-bar-val">9</div>
          </div>
        </div>
      </div>

      <div class="admin-card">
        <div class="admin-card-title">Key Facts</div>
        <table>
          <tr><td style="color:var(--text-muted)">Founded</td><td style="color:var(--gold)">1964</td></tr>
          <tr><td style="color:var(--text-muted)">Members</td><td>81 countries</td></tr>
          <tr><td style="color:var(--text-muted)">HQ</td><td>Abidjan</td></tr>
          <tr><td style="color:var(--text-muted)">President</td><td>Dr. Adesina</td></tr>
          <tr><td style="color:var(--text-muted)">2026 Approvals</td><td style="color:var(--teal-light)">$12.4B</td></tr>
        </table>
      </div>
    </div>
  </div>
</section>

@endsection
