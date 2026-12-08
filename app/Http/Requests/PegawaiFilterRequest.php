<?php

namespace App\Http\Requests;

use App\Models\Pegawai;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi parameter filter opsional daftar pegawai (?departemen=&gender=).
 */
class PegawaiFilterRequest extends FormRequest
{
    // Daftar pegawai boleh dilihat tanpa login (asumsi A4).
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'departemen' => ['nullable', 'integer'],
            'gender' => ['nullable', Rule::in(array_keys(Pegawai::GENDER_LABELS))],
        ];
    }
}
