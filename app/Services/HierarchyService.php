<?php

namespace App\Services;

use App\Models\Pegawai;
use Illuminate\Database\Eloquent\Builder;

/**
 * Garis hierarki Manager (asumsi A1): Manager adalah kepala departemennya, dan semua
 * pegawai aktif lain di departemen yang sama adalah bawahan langsungnya.
 */
class HierarchyService
{
    /**
     * Id bawahan Manager untuk filter org chart & dashboard (BR-05).
     *
     * @return list<int>
     */
    public function subordinateIds(Pegawai $manager): array
    {
        return $this->subordinatesQuery($manager)->pluck('id')->all();
    }

    /**
     * Data tree org chart (US-03): root = Manager, children = semua bawahan,
     * diurutkan level jabatan (Supervisor lalu Staff, asumsi A2) kemudian id.
     *
     * @return array{id: int, name: string, title: string, dept: string, level: int, children: list<array<string, mixed>>}
     */
    public function orgTree(Pegawai $manager): array
    {
        $manager->loadMissing('jabatan.departemen');

        $children = $this->subordinatesQuery($manager)
            ->with('jabatan.departemen')
            ->get()
            ->sortBy([
                fn (Pegawai $a, Pegawai $b): int => [$a->jabatan->level(), $a->id] <=> [$b->jabatan->level(), $b->id],
            ])
            ->map(fn (Pegawai $pegawai): array => $this->node($pegawai))
            ->values()
            ->all();

        return $this->node($manager, $children);
    }

    /**
     * Alur pegawai → jabatan → departemen: pegawai tidak punya kolom departemen,
     * jadi departemen Manager diambil dari jabatannya, lalu pegawai lain dicari
     * lewat jabatan yang departemenid-nya sama.
     */
    private function subordinatesQuery(Pegawai $manager): Builder
    {
        $manager->loadMissing('jabatan');

        return Pegawai::active()
            ->filter(['departemen' => $manager->jabatan->departemenid])
            ->whereKeyNot($manager->id)
            ->orderBy('id');
    }

    /**
     * @param  list<array<string, mixed>>  $children
     * @return array{id: int, name: string, title: string, dept: string, level: int, children: list<array<string, mixed>>}
     */
    private function node(Pegawai $pegawai, array $children = []): array
    {
        return [
            'id' => $pegawai->id,
            'name' => $pegawai->name,
            'title' => $pegawai->jabatan->name,
            'dept' => $pegawai->jabatan->departemen->name,
            'level' => $pegawai->jabatan->level(),
            'children' => $children,
        ];
    }
}
