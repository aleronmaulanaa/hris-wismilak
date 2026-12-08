<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pegawai extends Model
{
    public const STATUS_ACTIVE = 1;

    // Soft delete versi soal: pegawai tidak dihapus, hanya active = 0.
    public const STATUS_INACTIVE = 0;

    public const GENDER_PRIA = 'P';

    public const GENDER_WANITA = 'W';

    public const GENDER_LABELS = [
        self::GENDER_PRIA => 'Pria',
        self::GENDER_WANITA => 'Wanita',
    ];

    public const NAME_MAX_LENGTH = 150;

    public const ADDRESS_MAX_LENGTH = 200;

    // Kolom keahlian menyimpan daftar id keahlian sebagai teks, mis. "1,3,5".
    public const KEAHLIAN_SEPARATOR = ',';

    protected $table = 'pegawai';

    public $timestamps = false;

    protected $fillable = ['name', 'gender', 'jabatanid', 'address', 'keahlian', 'active'];

    public function jabatan(): BelongsTo
    {
        return $this->belongsTo(Jabatan::class, 'jabatanid');
    }

    public function authAccount(): HasOne
    {
        return $this->hasOne(AuthAccount::class, 'pegawaiid');
    }

    public function jawabanPegawai(): HasMany
    {
        return $this->hasMany(JawabanPegawai::class, 'pegawaiid');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('active', self::STATUS_ACTIVE);
    }

    public function scopeGenderTotals(Builder $query): Builder
    {
        return $query->select('gender')->selectRaw('COUNT(*) AS total')->groupBy('gender');
    }

    /**
     * Data pie chart gender dari pegawai aktif (US-02). Gender yang tidak punya pegawai
     * tetap dikirim dengan 0 agar urutan label (Pria, Wanita) selalu sama.
     *
     * @return array{labels: list<string>, data: list<int>}
     */
    public static function genderStatistic(): array
    {
        $totals = self::active()->genderTotals()->pluck('total', 'gender');

        return [
            'labels' => array_values(self::GENDER_LABELS),
            'data' => array_map(fn (string $gender): int => (int) ($totals[$gender] ?? 0), array_keys(self::GENDER_LABELS)),
        ];
    }

    /**
     * Filter opsional daftar pegawai: departemen (lewat jabatan) dan gender.
     *
     * @param  array{departemen?: int|string|null, gender?: string|null}  $filters
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['departemen'] ?? null, function (Builder $query, int|string $departemenId): void {
                // Pegawai tidak punya kolom departemen, jadi difilter lewat relasi jabatan.
                $query->whereHas('jabatan', fn (Builder $jabatan) => $jabatan->where('departemenid', $departemenId));
            })
            ->when($filters['gender'] ?? null, fn (Builder $query, string $gender) => $query->where('gender', $gender));
    }

    /**
     * Route model binding hanya menemukan pegawai aktif, sehingga pegawai yang sudah
     * di-soft delete (BR-02) otomatis 404 saat dibuka, diubah, atau dihapus lagi.
     */
    public function resolveRouteBinding($value, $field = null): ?self
    {
        return $this->active()->where($field ?? $this->getRouteKeyName(), $value)->firstOrFail();
    }

    /**
     * Mutator keahlian: array id dari form dibersihkan (unique, sort) lalu digabung
     * menjadi "1,3,5" sesuai format kolom VARCHAR di soal.
     */
    protected function keahlian(): Attribute
    {
        return Attribute::make(
            set: fn (array|string $value): string => collect(is_array($value) ? $value : explode(self::KEAHLIAN_SEPARATOR, $value))
                ->map(fn (int|string $id): int => (int) $id)
                ->unique()
                ->sort()
                ->implode(self::KEAHLIAN_SEPARATOR),
        );
    }

    /**
     * @return list<int>
     */
    public function keahlianIds(): array
    {
        return array_map('intval', explode(self::KEAHLIAN_SEPARATOR, $this->keahlian));
    }

    public function isActive(): bool
    {
        return (int) $this->active === self::STATUS_ACTIVE;
    }

    public function genderLabel(): string
    {
        return self::GENDER_LABELS[$this->gender] ?? $this->gender;
    }

    /**
     * Data untuk mengisi form edit (keahlian sebagai array id agar checkbox bisa dicentang).
     *
     * @return array{id: int, name: string, gender: string, jabatanid: int, address: string, keahlian: list<int>}
     */
    public function toFormData(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'gender' => $this->gender,
            'jabatanid' => $this->jabatanid,
            'address' => $this->address,
            'keahlian' => $this->keahlianIds(),
        ];
    }

    /**
     * Satu baris tabel daftar pegawai. Relasi jabatan.departemen harus sudah di-eager load.
     *
     * @param  array<int, string>  $keahlianNames  peta id => nama keahlian aktif
     * @return array{id: int, name: string, gender: string, gender_label: string, jabatan: ?string, departemen: ?string, address: string, keahlian: list<string>}
     */
    public function toTableRow(array $keahlianNames): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'gender' => $this->gender,
            'gender_label' => $this->genderLabel(),
            'jabatan' => $this->jabatan?->name,
            'departemen' => $this->jabatan?->departemen?->name,
            'address' => $this->address,
            // Id yang tidak ada di peta (keahlian nonaktif) tidak ditampilkan.
            'keahlian' => array_values(array_intersect_key($keahlianNames, array_flip($this->keahlianIds()))),
        ];
    }
}
