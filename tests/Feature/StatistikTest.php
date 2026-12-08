<?php

use App\Models\AuthAccount;
use App\Models\Departemen;

beforeEach(function () {
    $this->seed();
});

it('shows the statistik page without login', function () {
    $this->get(route('statistik.index'))
        ->assertOk()
        ->assertSee('gender-chart')
        ->assertSee(route('statistik.departemen'));
});

it('returns active pegawai totals per gender', function () {
    $this->getJson(route('statistik.gender'))
        ->assertOk()
        ->assertJsonPath('data.labels', ['Pria', 'Wanita'])
        ->assertJsonPath('data.data', [47, 49]);
});

it('returns active pegawai totals per departemen', function () {
    $this->getJson(route('statistik.departemen'))
        ->assertOk()
        ->assertJsonPath('data.labels', ['HR', 'IT', 'FACTORY', 'AUDIT', 'SALES', 'SUPPORT', 'PRODUCTION'])
        ->assertJsonPath('data.data', [12, 20, 15, 23, 20, 3, 3]);
});

it('keeps a departemen without pegawai with a total of 0', function () {
    Departemen::create(['name' => 'LEGAL', 'active' => Departemen::STATUS_ACTIVE]);

    $this->getJson(route('statistik.departemen'))
        ->assertOk()
        ->assertJsonPath('data.labels.7', 'LEGAL')
        ->assertJsonPath('data.data.7', 0);
});

it('decreases both statistics after a pegawai is soft deleted', function () {
    $nadia = AuthAccount::where('username', 'Nadia')->firstOrFail();

    // Pegawai 6 (Dani) adalah Pria di departemen HR.
    $this->actingAs($nadia)->deleteJson(route('pegawai.destroy', 6))->assertOk();

    $this->getJson(route('statistik.gender'))->assertJsonPath('data.data', [46, 49]);
    $this->getJson(route('statistik.departemen'))->assertJsonPath('data.data.0', 11);
});
