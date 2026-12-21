import {
  ADAPTATION_MAP,
  AUTHOR_NAME,
  COMPARISON,
  PROJECT_NAME,
  WORKERS_FREE_PLAN,
  filterServices,
} from './data';

interface Env {
  ASSETS: Fetcher;
  APP_NAME: string;
  APP_ENV: string;
  APP_DEBUG: string;
}

function jsonResponse(payload: unknown, status = 200): Response {
  return new Response(JSON.stringify(payload, null, 2), {
    status,
    headers: {
      'Content-Type': 'application/json; charset=utf-8',
      'Cache-Control': 'no-store',
      'X-Content-Type-Options': 'nosniff',
      'Referrer-Policy': 'strict-origin-when-cross-origin',
      'X-Powered-By': 'Cloudflare Workers (TypeScript)',
    },
  });
}

function withSecurityHeaders(response: Response): Response {
  const headers = new Headers(response.headers);
  headers.set('X-Content-Type-Options', 'nosniff');
  headers.set('Referrer-Policy', 'strict-origin-when-cross-origin');
  headers.set('X-Frame-Options', 'SAMEORIGIN');
  return new Response(response.body, {
    status: response.status,
    statusText: response.statusText,
    headers,
  });
}

export default {
  async fetch(request: Request, env: Env): Promise<Response> {
    const url = new URL(request.url);
    const pathname = url.pathname.replace(/\/+$/, '') || '/';
    const cf = (request as Request & { cf?: IncomingRequestCfProperties }).cf;

    if (pathname === '/api/health') {
      return jsonResponse({
        ok: true,
        runtime: 'Cloudflare Workers (V8 Isolate)',
        timestamp_utc: new Date().toISOString(),
      });
    }

    if (pathname === '/api/status') {
      return jsonResponse({
        project: PROJECT_NAME,
        app_name: env.APP_NAME ?? 'BulutPortal',
        author: AUTHOR_NAME,
        environment: env.APP_ENV ?? 'production',
        runtime: 'Cloudflare Workers (TypeScript / V8 Isolate)',
        platform: 'Cloudflare Workers Free Plan',
        status: 'operational',
        app_debug: String(env.APP_DEBUG).toLowerCase() === 'true',
        https: url.protocol === 'https:',
        edge: {
          colo: cf?.colo ?? 'LOCAL',
          country: cf?.country ?? 'N/A',
          http_protocol: cf?.httpProtocol ?? 'HTTP',
        },
        endpoints: [
          'GET /',
          'GET /mimari',
          'GET /api/status',
          'GET /api/services',
          'GET /api/services?category=edge',
          'GET /api/compare',
        ],
        timestamp_utc: new Date().toISOString(),
      });
    }

    if (pathname === '/api/services') {
      const category = url.searchParams.get('category');
      const services = filterServices(category);
      return jsonResponse({
        runtime: 'Cloudflare Workers (TypeScript / V8 Isolate)',
        category: category && category.trim() !== '' ? category.toLowerCase() : 'all',
        count: services.length,
        services,
      });
    }

    if (pathname === '/api/compare') {
      return jsonResponse({
        runtime: 'Cloudflare Workers (TypeScript / V8 Isolate)',
        comparison: COMPARISON,
        workers_free_plan: WORKERS_FREE_PLAN,
        adaptation_map: ADAPTATION_MAP,
      });
    }

    if (pathname.startsWith('/api/')) {
      return jsonResponse(
        {
          error: 'API uç noktası bulunamadı.',
          path: pathname,
          available_endpoints: ['/api/status', '/api/services', '/api/compare', '/api/health'],
        },
        404
      );
    }

    // Serve clean extensionless HTML routes from Workers Static Assets
    if (pathname === '/') {
      const res = await env.ASSETS.fetch(new Request(new URL('/index.html', url.origin), request));
      return withSecurityHeaders(res);
    }

    if (pathname === '/mimari') {
      const res = await env.ASSETS.fetch(new Request(new URL('/mimari.html', url.origin), request));
      return withSecurityHeaders(res);
    }

    const assetResponse = await env.ASSETS.fetch(request);
    return withSecurityHeaders(assetResponse);
  },
} satisfies ExportedHandler<Env>;
