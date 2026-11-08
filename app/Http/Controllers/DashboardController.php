<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\DashboardMetricsService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __construct(
        protected DashboardMetricsService $dashboardMetricsService,
    ) {}

    public function index(Request $request): Response
    {
        $selectedRole = $request->query('role');
        $data = $this->dashboardMetricsService->getDashboardData(
            $request->user(),
            is_string($selectedRole) ? $selectedRole : null
        );

        return Inertia::render('dashboard', $data);
    }
}

