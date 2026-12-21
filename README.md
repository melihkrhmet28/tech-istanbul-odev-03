# Tech Istanbul — Ödev 03: Bulut Altyapı & Servis Durum Portalı

**Hazırlayan:** Melih Karaahmet  
**Eğitim:** Tech Istanbul Bulut Teknolojileri Eğitimi (GCP • Laravel • Cloudflare Workers)  
**Tarih:** Aralık 2026  

## Proje Özeti

Bu depo, **Bulut Altyapı & Servis Durum Portalı** uygulamasının iki farklı çalışma ortamı için geliştirilmiş sürümlerini içerir:

1. **`laravel-app/`** — PHP 8.2 ve **Laravel 11** tabanlı MVC web uygulaması ve JSON API uç noktaları (yerel ortamda geliştirilip test edilmiştir).
2. **`cloudflare-worker/`** — Aynı arayüzü, veri modelini ve API uç noktalarını **Cloudflare Workers Free** (TypeScript + Static Assets) üzerinde çalıştıran sunucusuz uç (edge) sürümü.

## Yayın ve Kaynak Bağlantıları

- **GitHub Deposu:** https://github.com/melihkrhmet28/tech-istanbul-odev-03
- **Cloudflare Workers Canlı HTTPS Adresi:** https://tech-istanbul-odev-03.tech-istanbul-odev-03-worker.workers.dev
- **GCP Compute Engine Durumu:** Ücretsiz deneme / kredi alınamadığından ödev kuralları gereğince ücretli kaynak oluşturulmamıştır.

## Klasör Yapısı

```text
tech-istanbul-odev-03/
├── laravel-app/            # Laravel 11 web projesi (Blade + Controllers + API + Feature Test)
│   ├── app/Http/Controllers/PortalController.php
│   ├── app/Services/CloudDataService.php
│   ├── routes/web.php
│   ├── routes/api.php
│   ├── resources/views/
│   ├── public/css/portal.css
│   ├── public/js/portal.js
│   └── tests/Feature/PortalTest.php
└── cloudflare-worker/      # Cloudflare Workers Free (TypeScript + Static Assets)
    ├── src/index.ts
    ├── src/data.ts
    ├── public/
    ├── wrangler.jsonc
    ├── tsconfig.json
    └── package.json
```

## Uç Noktalar (Her İki Sürümde Ortak)

| Yöntem | Yol | Açıklama |
| :--- | :--- | :--- |
| `GET` | `/` | Ana sayfa — servis envanteri, KPI kartları ve canlı API test paneli |
| `GET` | `/mimari` | GCP Compute Engine vs Cloudflare Workers karşılaştırma ve uyarlama sayfası |
| `GET` | `/api/status` | Çalışma ortamı, `APP_DEBUG` durumu, HTTPS ve sistem metadatası |
| `GET` | `/api/services` | Tüm bulut servislerini döndürür (`?category=compute\|edge\|network\|storage`) |
| `GET` | `/api/compare` | Platform karşılaştırması, Workers Free limitleri ve Laravel uyarlama haritası |

## Yerel Çalıştırma

### Laravel 11
```bash
cd laravel-app
composer install
cp .env.example .env
php artisan key:generate
php artisan test
php artisan serve
```

### Cloudflare Workers (Yerel Önizleme)
```bash
cd cloudflare-worker
npm install
npm run typecheck
npm run dev
```

## Güvenlik Notları

- `.env` dosyaları, anahtarlar ve erişim belirteçleri (API token) `.gitignore` ile depo dışında tutulur.
- Yayın ortamında `APP_DEBUG=false` olarak yapılandırılmıştır.
