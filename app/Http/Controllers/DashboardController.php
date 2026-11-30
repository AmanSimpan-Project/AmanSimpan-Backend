<?php

namespace App\Http\Controllers;

use App\Http\Resources\DashboardResource;
use App\Services\DashboardService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    protected DashboardService $dashboardService;

    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    public function index(): JsonResponse
    {
        $dashboard = $this->dashboardService->getAdminDashboard();

        return response()->json([
            'success' => true,
            'message' => 'Berhasil mengambil data dashboard admin.',
            'data' => (new DashboardResource($dashboard))->resolve(),
        ], 200);
    }

    public function user(Request $request): JsonResponse
    {
        $dashboard = $this->dashboardService->getUserDashboard(
            $request->user()->id
        );

        return response()->json([
            'success' => true,
            'message' => 'Berhasil mengambil data dashboard pengguna.',
            'data' => (new DashboardResource($dashboard))->resolve(),
        ], 200);
    }
}
