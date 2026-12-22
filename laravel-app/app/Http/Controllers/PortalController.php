<?php

namespace App\Http\Controllers;

use App\Services\CloudDataService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortalController extends Controller
{
    public function __construct(
        private readonly CloudDataService $cloudData
    ) {
    }

    public function home(): View
    {
        return view('home', [
            'projectName' => CloudDataService::PROJECT_NAME,
            'authorName' => CloudDataService::AUTHOR_NAME,
            'services' => $this->cloudData->getServices(),
            'phpVersion' => PHP_VERSION,
            'laravelVersion' => app()->version(),
            'appDebug' => (bool) config('app.debug'),
        ]);
    }

    public function architecture(): View
    {
        return view('architecture', [
            'projectName' => CloudDataService::PROJECT_NAME,
            'authorName' => CloudDataService::AUTHOR_NAME,
            'comparison' => $this->cloudData->getComparison(),
            'workersFreePlan' => $this->cloudData->getWorkersFreePlan(),
            'adaptationMap' => $this->cloudData->getAdaptationMap(),
            'phpVersion' => PHP_VERSION,
        ]);
    }

    public function apiStatus(Request $request): JsonResponse
    {
        return response()->json([
            'project' => CloudDataService::PROJECT_NAME,
            'app_name' => config('app.name', 'BulutPortal'),
            'author' => CloudDataService::AUTHOR_NAME,
            'environment' => config('app.env', 'production'),
            'runtime' => 'Laravel ' . app()->version() . ' / PHP ' . PHP_VERSION,
            'platform' => config('app.platform', 'Yerel Laravel Sunucusu'),
            'status' => 'operational',
            'app_debug' => (bool) config('app.debug'),
            'https' => $request->isSecure(),
            'endpoints' => [
                'GET /',
                'GET /mimari',
                'GET /api/status',
                'GET /api/services',
                'GET /api/services?category=edge',
                'GET /api/compare',
            ],
            'timestamp_utc' => now()->utc()->toIso8601String(),
        ], 200, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    public function apiServices(Request $request): JsonResponse
    {
        $category = $request->query('category');
        $categoryStr = is_string($category) ? $category : null;
        $services = $this->cloudData->getServices($categoryStr);

        return response()->json([
            'runtime' => 'Laravel ' . app()->version() . ' / PHP ' . PHP_VERSION,
            'category' => ($categoryStr !== null && trim($categoryStr) !== '') ? strtolower(trim($categoryStr)) : 'all',
            'count' => count($services),
            'services' => $services,
        ], 200, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    public function apiCompare(): JsonResponse
    {
        return response()->json([
            'runtime' => 'Laravel ' . app()->version() . ' / PHP ' . PHP_VERSION,
            'comparison' => $this->cloudData->getComparison(),
            'workers_free_plan' => $this->cloudData->getWorkersFreePlan(),
            'adaptation_map' => $this->cloudData->getAdaptationMap(),
        ], 200, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }
}
