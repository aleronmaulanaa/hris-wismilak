<?php

namespace App\Http\Requests;

use App\Models\Jabatan;
use App\Models\Keahlian;
use App\Models\Pegawai;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi tambah/ubah pegawai (BR-03). Gagal → Laravel otomatis membalas HTTP 422 JSON.
 */
class PegawaiRequest extends FormRequest
{
    // Akses sudah dijaga middleware auth di route.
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
            // Hanya huruf (termasuk huruf beraksen), spasi, titik, apostrof, dan tanda hubung.
            'name' => ['required', 'string', 'max:'.Pegawai::NAME_MAX_LENGTH, 'regex:/^[\pL\s.\'-]+$/u'],
            'gender' => ['required', Rule::in(array_keys(Pegawai::GENDER_LABELS))],
            'jabatanid' => ['required', 'integer', Rule::exists(Jabatan::class, 'id')->where('active', Jabatan::STATUS_ACTIVE)],
            'address' => ['required', 'string', 'max:'.Pegawai::ADDRESS_MAX_LENGTH],
            'keahlian' => ['required', 'array', 'min:1'],
            'keahlian.*' => ['integer', 'distinct', Rule::exists(Keahlian::class, 'id')->where('active', Keahlian::STATUS_ACTIVE)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'integer' => ':attribute tidak valid.',
            'max' => ':attribute maksimal :max karakter.',
            'name.regex' => 'Nama hanya boleh berisi huruf, spasi, titik, apostrof, dan tanda hubung.',
            'gender.in' => 'Gender harus Pria (P) atau Wanita (W).',
            'jabatanid.exists' => 'Jabatan yang dipilih tidak terdaftar.',
            'keahlian.array' => 'Format keahlian tidak valid.',
            'keahlian.min' => 'Pilih minimal satu keahlian.',
            'keahlian.*.distinct' => 'Keahlian tidak boleh dipilih lebih dari sekali.',
            'keahlian.*.exists' => 'Keahlian yang dipilih tidak terdaftar.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'Nama',
            'gender' => 'Gender',
            'jabatanid' => 'Jabatan',
            'address' => 'Alamat',
            'keahlian' => 'Keahlian',
            'keahlian.*' => 'Keahlian',
        ];
    }
}
