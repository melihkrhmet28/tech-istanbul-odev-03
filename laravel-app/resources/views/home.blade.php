@extends('layouts.app')

@section('title', 'Bulut Altyapı & Servis Durum Portalı • Laravel ' . $laravelVersion)

@section('content')
  <section class="hero">
    <div class="container">
      <div class="hero-badge">Ödev 03 • {{ $authorName }} • Laravel MVC Sürümü</div>
      <h1>{{ $projectName }}</h1>
      <p>
        PHP {{ $phpVersion }} ve <strong>Laravel {{ $laravelVersion }}</strong> altyapısı kullanılarak
        geliştirilmiş; ana sayfa, mimari karşılaştırma sayfası ve JSON API uç noktalarına sahip web projesi.
      </p>
      <div class="hero-actions">
        <a href="{{ route('architecture') }}" class="btn btn-white">GCP vs Workers Karşılaştırması</a>
        <a href="{{ url('/api/compare') }}" class="btn btn-outline-white">Karşılaştırma JSON API</a>
      </div>
    </div>
  </section>

  <main>
    <div class="container">
      <section class="kpi-grid" aria-label="Sistem özet göstergeleri">
        <div class="kpi-card">
          <div class="kpi-label">İzlenen Servis</div>
          <div class="kpi-value" id="kpi-service-count">{{ count($services) }} Servis</div>
          <div class="kpi-sub">Compute, Edge, Network, Storage</div>
        </div>
        <div class="kpi-card">
          <div class="kpi-label">Sistem Durumu</div>
          <div class="kpi-value" style="color:#065f46;">● Operasyonel</div>
          <div class="kpi-sub">APP_DEBUG: {{ $appDebug ? 'true' : 'false' }} (Üretim Ayarı)</div>
        </div>
        <div class="kpi-card">
          <div class="kpi-label">Çalışma Ortamı</div>
          <div class="kpi-value">Laravel {{ $laravelVersion }}</div>
          <div class="kpi-sub">PHP {{ $phpVersion }} • Blade MVC</div>
        </div>
        <div class="kpi-card">
          <div class="kpi-label">API Uç Noktaları</div>
          <div class="kpi-value">4 JSON Route</div>
          <div class="kpi-sub">/status, /services, /compare, /health</div>
        </div>
      </section>

      <section class="section">
        <div class="section-head">
          <div>
            <h2>Bulut Servis Envanteri</h2>
            <p>Kategori seçimi <code>/api/services?category=...</code> uç noktasını dinamik olarak sorgular.</p>
          </div>
          <div class="filter-bar" role="group" aria-label="Kategori filtresi">
            <button type="button" class="filter-btn active" data-category="all">Tümü</button>
            <button type="button" class="filter-btn" data-category="compute">Compute</button>
            <button type="button" class="filter-btn" data-category="edge">Edge</button>
            <button type="button" class="filter-btn" data-category="network">Network</button>
            <button type="button" class="filter-btn" data-category="storage">Storage</button>
          </div>
        </div>
        <div class="service-grid" id="service-grid">
          @foreach ($services as $s)
            <article class="service-card">
              <div class="service-top">
                <span class="cat-badge">{{ ucfirst($s['category']) }}</span>
                <span class="status-badge">● Çalışıyor</span>
              </div>
              <h3>{{ $s['name'] }}</h3>
              <p>{{ $s['description'] }}</p>
              <div class="service-meta">
                <span>{{ $s['provider'] }}</span>
                <span>{{ $s['latency_ms'] }} ms • {{ $s['region'] }}</span>
              </div>
            </article>
          @endforeach
        </div>
      </section>

      <section class="section">
        <div class="section-head">
          <div>
            <h2>Canlı JSON API Test Paneli</h2>
            <p>Laravel <code>routes/api.php</code> üzerinden sunulan REST uç noktalarını doğrudan test edebilirsiniz.</p>
          </div>
        </div>
        <div class="panel">
          <div class="api-controls">
            <button type="button" class="btn btn-soft api-btn active" data-endpoint="/api/status">GET /api/status</button>
            <button type="button" class="btn btn-soft api-btn" data-endpoint="/api/services">GET /api/services</button>
            <button type="button" class="btn btn-soft api-btn" data-endpoint="/api/services?category=edge">GET /api/services?category=edge</button>
            <button type="button" class="btn btn-soft api-btn" data-endpoint="/api/compare">GET /api/compare</button>
            <span class="api-meta" id="api-meta">Hazır</span>
          </div>
          <pre class="json-viewer" id="api-output">Yükleniyor...</pre>
        </div>
      </section>
    </div>
  </main>
@endsection
