@extends('layouts.app')

@section('title', 'Mimari & Karşılaştırma • Bulut Altyapı Portalı')

@section('content')
  <section class="hero">
    <div class="container">
      <div class="hero-badge">Mimari Analiz &amp; Uyarlama Raporu</div>
      <h1>GCP Compute Engine vs. Cloudflare Workers</h1>
      <p>
        İki platformun sunucu yönetimi, ölçeklenebilirlik, maliyet ve çalışma ortamı açısından
        karşılaştırılması ile Laravel bileşenlerinin Workers ortamına uyarlama haritası.
      </p>
      <div class="hero-actions">
        <a href="{{ route('home') }}" class="btn btn-white">← Ana Sayfaya Dön</a>
        <a href="{{ url('/api/compare') }}" class="btn btn-outline-white">Ham JSON Çıktısı</a>
      </div>
    </div>
  </section>

  <main>
    <div class="container">
      <section class="section">
        <div class="section-head">
          <div>
            <h2>1. Platform Karşılaştırması</h2>
            <p>Sunucu yönetimi, ölçeklenebilirlik, maliyet ve çalışma ortamı kriterleri.</p>
          </div>
        </div>
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th style="width: 190px;">Kriter</th>
                <th>GCP Compute Engine (IaaS VM)</th>
                <th>Cloudflare Workers Free (Serverless Edge)</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($comparison as $row)
                <tr>
                  <td><strong>{{ $row['label'] }}</strong></td>
                  <td>{{ $row['gcp_compute_engine'] }}</td>
                  <td>{{ $row['cloudflare_workers'] }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </section>

      <section class="section">
        <div class="section-head">
          <div>
            <h2>2. Cloudflare Workers Free Plan Koşulları</h2>
            <p>Resmî Cloudflare dokümantasyonundan derlenen güncel ücretsiz kullanım sınırları.</p>
          </div>
        </div>
        <div class="limit-grid">
          @foreach ($workersFreePlan as $lim)
            <div class="limit-card">
              <div class="kpi-label">{{ $lim['metric'] }}</div>
              <div class="limit-val">{{ $lim['value'] }}</div>
              <p>{{ $lim['note'] }}</p>
            </div>
          @endforeach
        </div>
      </section>

      <section class="section">
        <div class="section-head">
          <div>
            <h2>3. Laravel → Cloudflare Workers Bileşen Uyarlaması</h2>
            <p>Standart PHP/Laravel yerine Workers uyumlu TypeScript &amp; Static Assets eşleştirmesi.</p>
          </div>
        </div>
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Laravel Bileşeni</th>
                <th>Cloudflare Workers Karşılığı</th>
                <th>Uyarlama Notu</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($adaptationMap as $item)
                <tr>
                  <td><code>{{ $item['laravel_component'] }}</code></td>
                  <td><strong>{{ $item['workers_equivalent'] }}</strong></td>
                  <td>{{ $item['notes'] }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        <div class="info-banner">
          <strong>GCP Yayın Notu:</strong> GCP ücretsiz kredi / deneme hesabı alınamadığı için ödev kuralları
          gereğince ücretli kaynak oluşturulmamış; proje yerel Laravel ortamında doğrulanıp Cloudflare Workers Free
          üzerinde canlı HTTPS yayına alınmıştır.
        </div>
      </section>
    </div>
  </main>
@endsection
