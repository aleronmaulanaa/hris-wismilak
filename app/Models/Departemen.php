<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Query\JoinClause;

class Departemen extends Model
{
    public const STATUS_ACTIVE = 1;

    public const STATUS_INACTIVE = 0;

    protected $table = 'departemen';

    public $timestamps = false;

    protected $fillable = ['name', 'active'];

    public function jabatan(): HasMany
    {
        return $this->hasMany(Jabatan::class, 'departemenid');
    }

    // Kolom diberi nama tabel ("departemen.active") karena jabatan & pegawai juga punya kolom active saat di-join.
    public function scopeActive(Builder $query): Builder
    {
        return $query->where($query->qualifyColumn('active'), self::STATUS_ACTIVE);
    }

    /**
     * Jumlah pegawai aktif per departemen (US-02). LEFT JOIN agar departemen tanpa pegawai
     * tetap muncul dengan total 0; syarat pegawai aktif ada di ON, bukan WHERE, supaya
     * baris departemen kosong tidak ikut terbuang.
     */
    public function scopeWithActivePegawaiTotal(Builder $query): Builder
    {
        return $query
            ->leftJoin('jabatan', 'jabatan.departemenid', '=', 'departemen.id')
            ->leftJoin('pegawai', function (JoinClause $join): void {
                $join->on('pegawai.jabatanid', '=', 'jabatan.id')
                    ->where('pegawai.active', Pegawai::STATUS_ACTIVE);
            })
            ->select('departemen.id', 'departemen.name')
            ->selectRaw('COUNT(pegawai.id) AS total')
            ->groupBy('departemen.id', 'departemen.name')
            ->orderBy('departemen.id');
    }

    /**
     * Data bar chart departemen: semua departemen aktif beserta jumlah pegawai aktifnya.
     *
     * @return array{labels: list<string>, data: list<int>}
     */
    public static function pegawaiStatistic(): array
    {
        $rows = self::active()->withActivePegawaiTotal()->get();

        return [
            'labels' => $rows->pluck('name')->all(),
            'data' => $rows->map(fn (self $row): int => (int) $row->total)->all(),
        ];
    }

    /**
     * Memuat hanya jabatan aktif, untuk dropdown jabatan yang dikelompokkan per departemen.
     */
    public function scopeWithActiveJabatan(Builder $query): Builder
    {
        return $query->with(['jabatan' => fn (HasMany $jabatan) => $jabatan->active()->orderBy('name')]);
    }
}
