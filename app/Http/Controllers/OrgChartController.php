<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use App\Services\HierarchyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrgChartController extends Controller
{
    public function index(): View
    {
        return view('orgchart.index', ['levelLabels' => Jabatan::LEVEL_LABELS]);
    }

    public function data(Request $request, HierarchyService $hierarchy): JsonResponse
    {
        return response()->json([
            'message' => 'Struktur organisasi berhasil dimuat.',
            'data' => $hierarchy->orgTree($request->user()->pegawai),
        ]);
    }
}
