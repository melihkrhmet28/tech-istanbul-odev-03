(() => {
  const categoryLabels = {
    compute: 'Compute',
    edge: 'Edge',
    network: 'Network',
    storage: 'Storage',
  };

  function escapeHtml(value) {
    return String(value ?? '')
      .replaceAll('&', '&amp;')
      .replaceAll('<', '&lt;')
      .replaceAll('>', '&gt;')
      .replaceAll('"', '&quot;')
      .replaceAll("'", '&#39;');
  }

  function renderServices(items) {
    const grid = document.getElementById('service-grid');
    if (!grid) return;

    if (!items || items.length === 0) {
      grid.innerHTML = '<div class="panel">Bu kategoride kayıtlı servis bulunamadı.</div>';
      return;
    }

    grid.innerHTML = items
      .map(
        (s) => `
        <article class="service-card">
          <div class="service-top">
            <span class="cat-badge">${escapeHtml(categoryLabels[s.category] || s.category)}</span>
            <span class="status-badge">● Çalışıyor</span>
          </div>
          <h3>${escapeHtml(s.name)}</h3>
          <p>${escapeHtml(s.description)}</p>
          <div class="service-meta">
            <span>${escapeHtml(s.provider)}</span>
            <span>${escapeHtml(s.latency_ms)} ms • ${escapeHtml(s.region)}</span>
          </div>
        </article>`
      )
      .join('');
  }

  async function fetchApi(endpoint, buttonEl) {
    const viewer = document.getElementById('api-output');
    const meta = document.getElementById('api-meta');
    if (!viewer) return;

    document.querySelectorAll('.api-btn').forEach((b) => b.classList.remove('active'));
    if (buttonEl) buttonEl.classList.add('active');

    viewer.textContent = 'İstek gönderiliyor...';
    const start = performance.now();
    try {
      const res = await fetch(endpoint, { headers: { Accept: 'application/json' } });
      const elapsed = Math.round(performance.now() - start);
      const data = await res.json();
      viewer.textContent = JSON.stringify(data, null, 2);
      if (meta) {
        meta.textContent = `GET ${endpoint} • HTTP ${res.status} • ${elapsed} ms`;
      }
      if (endpoint === '/api/status' && data.edge && data.edge.colo) {
        const edgeEl = document.getElementById('edge-colo');
        if (edgeEl) edgeEl.textContent = `${data.edge.colo} (${data.edge.country || 'Edge'})`;
      }
    } catch (err) {
      viewer.textContent = `Hata: ${err instanceof Error ? err.message : String(err)}`;
      if (meta) meta.textContent = `GET ${endpoint} • Hata`;
    }
  }

  async function loadServices(category) {
    const query = category && category !== 'all' ? `?category=${encodeURIComponent(category)}` : '';
    const countEl = document.getElementById('kpi-service-count');
    try {
      const res = await fetch(`/api/services${query}`);
      const data = await res.json();
      renderServices(data.services || []);
      if (countEl && (!category || category === 'all')) {
        countEl.textContent = `${data.count} Servis`;
      }
    } catch (err) {
      const grid = document.getElementById('service-grid');
      if (grid) grid.innerHTML = `<div class="panel">Veri yüklenemedi: ${escapeHtml(err)}</div>`;
    }
  }

  async function hydrateArchitecturePage() {
    const compBody = document.getElementById('comparison-tbody');
    const limitsGrid = document.getElementById('limits-grid');
    const adaptBody = document.getElementById('adaptation-tbody');
    if (!compBody && !limitsGrid && !adaptBody) return;

    try {
      const res = await fetch('/api/compare');
      const data = await res.json();

      if (compBody && Array.isArray(data.comparison)) {
        compBody.innerHTML = data.comparison
          .map(
            (row) => `
            <tr>
              <td><strong>${escapeHtml(row.label)}</strong></td>
              <td>${escapeHtml(row.gcp_compute_engine)}</td>
              <td>${escapeHtml(row.cloudflare_workers)}</td>
            </tr>`
          )
          .join('');
      }

      if (limitsGrid && Array.isArray(data.workers_free_plan)) {
        limitsGrid.innerHTML = data.workers_free_plan
          .map(
            (lim) => `
            <div class="limit-card">
              <div class="kpi-label">${escapeHtml(lim.metric)}</div>
              <div class="limit-val">${escapeHtml(lim.value)}</div>
              <p>${escapeHtml(lim.note)}</p>
            </div>`
          )
          .join('');
      }

      if (adaptBody && Array.isArray(data.adaptation_map)) {
        adaptBody.innerHTML = data.adaptation_map
          .map(
            (item) => `
            <tr>
              <td><code>${escapeHtml(item.laravel_component)}</code></td>
              <td><strong>${escapeHtml(item.workers_equivalent)}</strong></td>
              <td>${escapeHtml(item.notes)}</td>
            </tr>`
          )
          .join('');
      }
    } catch (err) {
      console.error('Karşılaştırma verisi alınamadı:', err);
    }
  }

  document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.filter-btn').forEach((btn) => {
      btn.addEventListener('click', () => {
        document.querySelectorAll('.filter-btn').forEach((b) => b.classList.remove('active'));
        btn.classList.add('active');
        loadServices(btn.getAttribute('data-category') || 'all');
      });
    });

    document.querySelectorAll('.api-btn').forEach((btn) => {
      btn.addEventListener('click', () => {
        fetchApi(btn.getAttribute('data-endpoint') || '/api/status', btn);
      });
    });

    if (document.getElementById('service-grid') && document.body.getAttribute('data-hydrate-services') === 'true') {
      loadServices('all');
    }

    if (document.getElementById('api-output')) {
      const firstBtn = document.querySelector('.api-btn[data-endpoint="/api/status"]');
      fetchApi('/api/status', firstBtn);
    }

    if (document.body.getAttribute('data-hydrate-compare') === 'true') {
      hydrateArchitecturePage();
    }
  });
})();
