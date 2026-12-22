# Tech Istanbul — Ödev 03: Bulut Altyapı & Servis Durum Portalı

**Hazırlayan:** Melih Karaahmet  
**Eğitim:** Tech Istanbul Bulut Teknolojileri Eğitimi (GCP • Laravel • Cloudflare Workers)  
**Tarih:** Aralık 2026  

## Proje Özeti

Bu depo, **Bulut Altyapı & Servis Durum Portalı** uygulamasının iki farklı çalışma ortamı için geliştirilmiş sürümlerini içerir:

1. **`laravel-app/`** — PHP 8.2 / 8.5 ve **Laravel 11.57.2** tabanlı MVC web uygulaması ve JSON API uç noktaları (yerel ortamda geliştirilip test edilmiş, eğitmen onayıyla **AWS EC2 Free Tier** Ubuntu Linux VM üzerinde canlı yayına alınmıştır).
2. **`cloudflare-worker/`** — Aynı arayüzü, veri modelini ve API uç noktalarını **Cloudflare Workers Free** (TypeScript + Static Assets) üzerinde çalıştıran sunucusuz uç (edge) sürümü.

## Yayın ve Kaynak Bağlantıları

- **GitHub Deposu:** https://github.com/melihkrhmet28/tech-istanbul-odev-03
- **AWS EC2 Canlı HTTP Adresi (IP):** http://16.171.250.98
- **AWS EC2 Public DNS Adresi:** http://ec2-16-171-250-98.eu-north-1.compute.amazonaws.com
- **Cloudflare Workers Canlı HTTPS Adresi:** https://tech-istanbul-odev-03.tech-istanbul-odev-03-worker.workers.dev
- **GCP / AWS EC2 Notu:** GCP ücretsiz kredisi hesaba tanımlanamadığı için ücretli GCP kaynağı oluşturulmamış; eğitmen onayıyla Bölüm 2 (IaaS Linux VM deploy) **AWS EC2 Free Tier (`t3.micro`, Stockholm `eu-north-1b`)** üzerinde tamamlanmıştır.

## AWS EC2 Sunucu ve Dağıtım Özeti

| Özellik | Değer |
| :--- | :--- |
| **Instance ID / Ad** | `i-07713f51d578dcc4a` (`tech-istanbul-odev-03-laravel`) |
| **Tip / Depolama** | `t3.micro` • `8 GiB gp3` |
| **Bölge / AZ** | `eu-north-1b` (Europe / Stockholm) |
| **İşletim Sistemi** | `Ubuntu 26.04.1 LTS` (`7.0.0-1021-aws x86_64`) |
| **Genel IP / DNS** | `16.171.250.98` / `ec2-16-171-250-98.eu-north-1.compute.amazonaws.com` |
| **Güvenlik Grubu** | Inbound TCP `22` (SSH), `80` (HTTP), `443` (HTTPS) |
| **Web / PHP Yığını** | `nginx/1.28.3 (Ubuntu)` • `PHP 8.5.4 (FPM/CLI)` • `Composer 2.9.5` |
| **Belge Kökü (root)** | `/var/www/tech-istanbul-odev-03/laravel-app/public` |
| **PHP-FPM Soketi** | `/run/php/php8.5-fpm.sock` |
| **Üretim Ayarları** | `APP_ENV=production`, `APP_DEBUG=false`, `APP_PLATFORM="AWS EC2 (Ubuntu + Nginx + PHP-FPM)"` |

### Dağıtım Adımları (Özet)

```bash
# 1. Paket kurulumu
sudo apt-get update && sudo DEBIAN_FRONTEND=noninteractive apt-get install -y \
  nginx git unzip curl composer php-cli php-fpm php-mbstring php-xml php-curl php-zip php-sqlite3 php-bcmath

# 2. Depo klonlama ve bağımlılıklar
git clone https://github.com/melihkrhmet28/tech-istanbul-odev-03.git /var/www/tech-istanbul-odev-03
cd /var/www/tech-istanbul-odev-03/laravel-app
composer install --no-dev --optimize-autoloader --no-interaction

# 3. Ortam dosyası, izinler ve önbellekleme (.env değerleri repoya dahil edilmez)
cp .env.example .env
# APP_ENV=production, APP_DEBUG=false, APP_URL=http://16.171.250.98 ve APP_PLATFORM değerlerini tanımlayın
php artisan key:generate --force
touch database/database.sqlite
php artisan config:cache && php artisan route:cache && php artisan view:cache
sudo chown -R www-data:www-data storage bootstrap/cache database
sudo chmod -R 775 storage bootstrap/cache database

# 4. Nginx sanal konak yapılandırması (/etc/nginx/sites-available/laravel-odev03)
sudo ln -sf /etc/nginx/sites-available/laravel-odev03 /etc/nginx/sites-enabled/
sudo rm -f /etc/nginx/sites-enabled/default
sudo nginx -t && sudo systemctl enable --now php8.5-fpm nginx && sudo systemctl reload nginx
```

> **Maliyet Kontrolü:** `http://16.171.250.98` (`ec2-16-171-250-98.eu-north-1.compute.amazonaws.com` / `i-07713f51d578dcc4a`) adresi teslim kanıtları alındıktan sonra **sonlandırılmıştır (Terminated)** ve ücretli kaynak kalmadığı kontrol edilmiştir.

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

- `.env` dosyaları, `*.pem`/`*.key` SSH anahtarları ve erişim belirteçleri (API token) `.gitignore` ile depo dışında tutulur.
- Yayın ortamlarında `APP_DEBUG=false` olarak yapılandırılmış ve Nginx üzerinde `/.env` erişimi `HTTP 403 Forbidden` ile engellenmiştir.
