<?php

namespace App\Http\Controllers;

use App\Models\Departemen;
use App\Models\Pegawai;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class StatistikController extends Controller
{
    public function index(): View
    {
        return view('statistik.index');
    }

    public function gender(): JsonResponse
    {
        return response()->json([
            'message' => 'Statistik gender berhasil dimuat.',
            'data' => Pegawai::genderStatistic(),
        ]);
    }

    public function departemen(): JsonResponse
    {
        return response()->json([
            'message' => 'Statistik departemen berhasil dimuat.',
            'data' => Departemen::pegawaiStatistic(),
        ]);
    }
}
