<?php

namespace App\Http\Controllers;

use App\Services\QuizAnalyticsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('dashboard.index');
    }

    public function data(Request $request, QuizAnalyticsService $analytics): JsonResponse
    {
        return response()->json([
            'message' => 'Data dashboard berhasil dimuat.',
            'data' => $analytics->summary($request->user()),
        ]);
    }
}
