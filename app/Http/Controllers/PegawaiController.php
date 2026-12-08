<?php

namespace App\Http\Controllers;

use App\Http\Requests\PegawaiFilterRequest;
use App\Http\Requests\PegawaiRequest;
use App\Models\Departemen;
use App\Models\Keahlian;
use App\Models\Pegawai;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PegawaiController extends Controller
{
    public function index(): View
    {
        return view('pegawai.index', [
            'departemenList' => Departemen::active()->withActiveJabatan()->orderBy('name')->get(),
            'keahlianList' => Keahlian::active()->orderBy('id')->get(),
            'genderLabels' => Pegawai::GENDER_LABELS,
        ]);
    }

    public function data(PegawaiFilterRequest $request): JsonResponse
    {
        $keahlianNames = Keahlian::activeNamesById();

        $pegawai = Pegawai::active()
            ->filter($request->validated())
            ->with('jabatan.departemen')
            ->orderBy('id')
            ->get();

        return response()->json([
            'message' => 'Daftar pegawai berhasil dimuat.',
            'data' => $pegawai->map(fn (Pegawai $item): array => $item->toTableRow($keahlianNames)),
        ]);
    }

    public function show(Pegawai $pegawai): JsonResponse
    {
        return response()->json([
            'message' => 'Data pegawai berhasil dimuat.',
            'data' => $pegawai->toFormData(),
        ]);
    }

    public function store(PegawaiRequest $request): JsonResponse
    {
        $pegawai = Pegawai::create([...$request->validated(), 'active' => Pegawai::STATUS_ACTIVE]);

        return response()->json([
            'message' => 'Pegawai berhasil ditambahkan.',
            'data' => $pegawai->toFormData(),
        ], Response::HTTP_CREATED);
    }

    public function update(PegawaiRequest $request, Pegawai $pegawai): JsonResponse
    {
        $pegawai->update($request->validated());

        return response()->json([
            'message' => 'Data pegawai berhasil diperbarui.',
            'data' => $pegawai->toFormData(),
        ]);
    }

    /**
     * Soft delete versi soal (BR-02): hanya mengubah active menjadi 0, tanpa DELETE FROM.
     */
    public function destroy(Pegawai $pegawai): JsonResponse
    {
        $pegawai->update(['active' => Pegawai::STATUS_INACTIVE]);

        return response()->json([
            'message' => 'Pegawai berhasil dihapus.',
            'data' => ['id' => $pegawai->id],
        ]);
    }
}
