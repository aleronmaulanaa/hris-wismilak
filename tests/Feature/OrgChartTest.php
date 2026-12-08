<?php

use App\Models\AuthAccount;
use Database\Seeders\DemoUserSeeder;

beforeEach(function () {
    $this->seed();
    $this->seed(DemoUserSeeder::class);
    $this->nadia = AuthAccount::where('username', 'Nadia')->firstOrFail();
    $this->dani = AuthAccount::where('username', 'Dani')->firstOrFail();
});

it('redirects a guest to the login page', function () {
    $this->get(route('struktur-organisasi.index'))->assertRedirect(route('login'));
});

it('returns 401 json for a guest requesting org chart data', function () {
    $this->getJson(route('struktur-organisasi.data'))->assertUnauthorized();
});

it('forbids non-manager from the org chart page', function () {
    $this->actingAs($this->dani)
        ->get(route('struktur-organisasi.index'))
        ->assertForbidden()
        ->assertSee('Akses Ditolak');
});

it('forbids non-manager from the org chart data endpoint', function () {
    $this->actingAs($this->dani)
        ->getJson(route('struktur-organisasi.data'))
        ->assertForbidden();
});

it('shows the org chart page to a manager', function () {
    $this->actingAs($this->nadia)
        ->get(route('struktur-organisasi.index'))
        ->assertOk()
        ->assertSee(route('struktur-organisasi.data'))
        ->assertSee('Supervisor');
});

it('returns the manager tree ordered by level then id', function () {
    $response = $this->actingAs($this->nadia)->getJson(route('struktur-organisasi.data'))->assertOk();

    $response->assertJsonPath('data.name', 'Nadia')
        ->assertJsonPath('data.dept', 'HR')
        ->assertJsonPath('data.level', 1);

    $children = collect($response->json('data.children'));

    expect($children->pluck('id')->all())->toBe([6, 66, 9, 21, 28, 31, 37, 38, 44, 85, 89])
        ->and($children->pluck('name')->all())->toBe([
            'Dani', 'Permata', 'Faisal', 'Panji', 'Sandi', 'Wahyu', 'Ardi', 'Doni', 'Kevin', 'Gaby', 'Lestari',
        ])
        ->and($children->pluck('level')->all())->toBe([2, 2, 3, 3, 3, 3, 3, 3, 3, 3, 3]);
});

it('keeps pegawai from other departemen out of the manager tree', function () {
    $children = $this->actingAs($this->nadia)
        ->getJson(route('struktur-organisasi.data'))
        ->json('data.children');

    expect($children)->each(fn ($node) => $node->dept->toBe('HR')->children->toBe([]));
});

it('shows the number of subordinates for every manager', function (string $username, int $total) {
    $manager = AuthAccount::where('username', $username)->firstOrFail();

    $this->actingAs($manager)
        ->getJson(route('struktur-organisasi.data'))
        ->assertOk()
        ->assertJsonCount($total, 'data.children');
})->with([
    ['Agus', 2], ['Bayu', 2], ['Basuki', 19], ['Irfan', 14], ['Joni', 19], ['Ayu', 22], ['Nadia', 11],
]);
