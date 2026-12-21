<?php

namespace App\Services;

class CloudDataService
{
    public const PROJECT_NAME = 'Bulut Altyapı & Servis Durum Portalı';
    public const AUTHOR_NAME = 'Melih Karaahmet';

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getServices(?string $category = null): array
    {
        $services = [
            [
                'id' => 'compute-engine-vm',
                'name' => 'Compute Engine VM (IaaS)',
                'category' => 'compute',
                'provider' => 'Google Cloud Platform',
                'status' => 'operational',
                'latency_ms' => 48,
                'region' => 'europe-west1 (Belçika)',
                'description' => 'Linux sanal sunucu üzerinde PHP 8.2, Composer ve Nginx/Apache ile tam Laravel çalışma ortamı.',
            ],
            [
                'id' => 'cloudflare-workers-edge',
                'name' => 'Cloudflare Workers Edge',
                'category' => 'edge',
                'provider' => 'Cloudflare',
                'status' => 'operational',
                'latency_ms' => 14,
                'region' => 'Global Anycast (300+ PoP)',
                'description' => 'V8 Isolate tabanlı sunucusuz uç (edge) çalışma ortamı ile düşük gecikmeli API ve statik içerik sunumu.',
            ],
            [
                'id' => 'https-tls-gateway',
                'name' => 'Otomatik HTTPS / TLS 1.3 Gateway',
                'category' => 'network',
                'provider' => 'Cloudflare Edge TLS',
                'status' => 'operational',
                'latency_ms' => 11,
                'region' => 'Global Edge',
                'description' => 'Ücretsiz *.workers.dev alt alan adında otomatik TLS sertifikası ve şifreli HTTPS trafiği.',
            ],
            [
                'id' => 'dns-anycast-routing',
                'name' => 'Anycast DNS & Yönlendirme',
                'category' => 'network',
                'provider' => 'Cloudflare Network',
                'status' => 'operational',
                'latency_ms' => 9,
                'region' => 'Global Anycast',
                'description' => 'Kullanıcı isteklerini coğrafi olarak en yakın veri merkezine yönlendiren dağıtık ağ katmanı.',
            ],
            [
                'id' => 'static-assets-storage',
                'name' => 'Workers Static Assets',
                'category' => 'storage',
                'provider' => 'Cloudflare Workers',
                'status' => 'operational',
                'latency_ms' => 12,
                'region' => 'Global Edge Cache',
                'description' => 'HTML, CSS ve JavaScript dosyalarının uç sunucularda önbelleklenerek hızlı biçimde sunulması.',
            ],
            [
                'id' => 'sqlite-local-store',
                'name' => 'SQLite & Git Kaynak Yönetimi',
                'category' => 'storage',
                'provider' => 'Laravel / GitHub',
                'status' => 'operational',
                'latency_ms' => 6,
                'region' => 'Yerel & github.com',
                'description' => 'Laravel uygulamasında hafif yerel veri yönetimi ve GitHub üzerinde sürüm kontrollü kaynak kodu.',
            ],
        ];

        if ($category === null || trim($category) === '' || in_array(strtolower($category), ['all', 'tumu'], true)) {
            return $services;
        }

        $normalized = strtolower(trim($category));

        return array_values(array_filter(
            $services,
            fn (array $item): bool => $item['category'] === $normalized
        ));
    }

    /**
     * @return array<int, array<string, string>>
     */
    public function getComparison(): array
    {
        return [
            [
                'key' => 'sunucu_yonetimi',
                'label' => 'Sunucu Yönetimi',
                'gcp_compute_engine' => 'Tam kontrollü Linux sanal sunucu (VM). İşletim sistemi güncellemeleri, SSH erişimi, PHP/Composer kurulumu, güvenlik duvarı ve Nginx/Apache yapılandırması kullanıcı sorumluluğundadır.',
                'cloudflare_workers' => 'Tamamen sunucusuz (serverless) yapı. İşletim sistemi, yama, web sunucusu veya SSL yenileme yönetimi gerekmez; yalnızca uygulama kodu yayınlanır.',
            ],
            [
                'key' => 'olceklenebilirlik',
                'label' => 'Ölçeklenebilirlik',
                'gcp_compute_engine' => 'Tekil VM kaynakları (vCPU/RAM) sabittir. Yoğun trafikte dikey ölçekleme veya Managed Instance Group ile yatay otomatik ölçekleme yapılandırılmalıdır.',
                'cloudflare_workers' => 'Global Anycast ağında otomatik olarak ölçeklenir. İstekler kullanıcıya en yakın veri merkezinde V8 Isolate olarak milisaniyeler içinde çalıştırılır.',
            ],
            [
                'key' => 'maliyet',
                'label' => 'Maliyet',
                'gcp_compute_engine' => 'Sanal sunucu açık kaldığı sürece saatlik/aylık kaynak ücreti oluşur (ücretsiz kredi veya Always Free e2-micro koşulları dışında ücretlidir).',
                'cloudflare_workers' => 'Ücretsiz plan kapsamında günlük 100.000 istek bedelsizdir; kullanılmadığı zaman sıfıra ölçeklenir ve kredi kartı zorunluluğu olmadan başlanabilir.',
            ],
            [
                'key' => 'calisma_ortami',
                'label' => 'Çalışma Ortamı',
                'gcp_compute_engine' => 'Standart Linux üzerinde PHP 8.2, Composer, Laravel tam çatısı, arka plan kuyrukları (queue), MySQL/PostgreSQL gibi her türlü yazılım kurulabilir.',
                'cloudflare_workers' => 'Standart PHP/Laravel çalışma ortamı sunmaz; V8 JavaScript/TypeScript (ve WebAssembly) tabanlı hafif uç fonksiyonları ve statik varlıkları çalıştırır.',
            ],
        ];
    }

    /**
     * @return array<int, array<string, string>>
     */
    public function getWorkersFreePlan(): array
    {
        return [
            [
                'metric' => 'Günlük İstek Limiti',
                'value' => '100.000 istek / gün',
                'note' => 'Hesaptaki tüm Workers betikleri arasında paylaşılır, UTC 00:00’da sıfırlanır.',
            ],
            [
                'metric' => 'CPU Süresi',
                'value' => '10 ms / istek',
                'note' => 'Aktif işlem süresini kapsar; ağ I/O ve alt istek bekleme süreleri dahil değildir.',
            ],
            [
                'metric' => 'Bellek (Memory)',
                'value' => '128 MB / Isolate',
                'note' => 'Her Worker isolate örneği için bellek sınırıdır.',
            ],
            [
                'metric' => 'Alt İstek (Subrequest)',
                'value' => '50 alt istek / istek',
                'note' => 'Tek bir Worker çağrısı içinde yapılabilecek maksimum dış fetch/servis çağrısı.',
            ],
            [
                'metric' => 'Betik Boyut Limiti',
                'value' => '64 MiB (sıkıştırılmamış)',
                'note' => 'Cloudflare güncel dokümantasyonunda Free ve Paid için toplam yükleme sınırıdır.',
            ],
            [
                'metric' => 'HTTPS / TLS Desteği',
                'value' => 'Otomatik Ücretsiz TLS',
                'note' => '*.workers.dev alt alan adı varsayılan olarak HTTPS (TLS 1.3) üzerinden sunulur.',
            ],
        ];
    }

    /**
     * @return array<int, array<string, string>>
     */
    public function getAdaptationMap(): array
    {
        return [
            [
                'laravel_component' => 'Blade Şablonları (resources/views/*.blade.php)',
                'workers_equivalent' => 'Statik HTML5 Arayüz (public/index.html, public/mimari.html)',
                'notes' => 'Sayfa tasarımı, gezinme menüsü ve görsel kimlik korunarak statik varlığa dönüştürüldü.',
            ],
            [
                'laravel_component' => 'routes/web.php & routes/api.php + PortalController',
                'workers_equivalent' => 'TypeScript Fetch Handler (src/index.ts)',
                'notes' => 'URL yönlendirme (/, /mimari, /api/status, /api/services, /api/compare) ve JSON yanıtları TypeScript ile yeniden yazıldı.',
            ],
            [
                'laravel_component' => 'app/Services/CloudDataService.php',
                'workers_equivalent' => 'Tip Güvenli Veri Modülü (src/data.ts)',
                'notes' => 'Servis envanteri, karşılaştırma verileri ve ücretsiz plan koşulları aynı JSON şemasıyla taşındı.',
            ],
            [
                'laravel_component' => '.env & config/app.php (APP_DEBUG=false)',
                'workers_equivalent' => 'wrangler.jsonc (vars bölümü)',
                'notes' => 'Ortam değişkenleri ve statik varlık bağlamı (ASSETS) Wrangler yapılandırmasına alındı.',
            ],
            [
                'laravel_component' => 'PHP-FPM + Nginx/Apache (Compute Engine VM)',
                'workers_equivalent' => 'Cloudflare V8 Isolate + request.cf',
                'notes' => 'Sunucu yönetimi ortadan kalktı; canlı veri merkezi (colo) ve HTTPS bilgisi doğrudan request.cf üzerinden okunuyor.',
            ],
        ];
    }
}
