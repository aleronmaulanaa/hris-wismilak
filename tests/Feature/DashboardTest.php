<?php

use App\Models\AuthAccount;
use App\Models\Pegawai;
use Database\Seeders\DemoUserSeeder;

beforeEach(function () {
    $this->seed();
    $this->seed(DemoUserSeeder::class);
});

it('redirects a guest to the login page', function () {
    $this->get(route('dashboard.index'))->assertRedirect(route('login'));
});

it('returns 401 json for a guest requesting dashboard data', function () {
    $this->getJson(route('dashboard.data'))->assertUnauthorized();
});

it('shows the dashboard page to a logged in user', function () {
    $this->actingAs(AuthAccount::where('username', 'Nadia')->firstOrFail())
        ->get(route('dashboard.index'))
        ->assertOk()
        ->assertSee(route('dashboard.data'))
        ->assertSee('Pegawai Nilai 100');
});

it('matches the expected dashboard numbers for every manager', function (
    string $username,
    string $departemen,
    int $subordinateTotal,
    int $perfectTotal,
    float $averageScore,
    array $correctTotals,
    array $keahlianTotals,
) {
    $response = $this->actingAs(AuthAccount::where('username', $username)->firstOrFail())
        ->getJson(route('dashboard.data'))
        ->assertOk()
        ->assertJsonPath('data.scope.label', "{$subordinateTotal} bawahan - Departemen {$departemen}")
        ->assertJsonPath('data.kpi.pegawai_total', $subordinateTotal)
        ->assertJsonPath('data.kpi.perfect_total', $perfectTotal)
        ->assertJsonPath('data.keahlian.labels', ['Excel', 'PHP', 'Mysql', 'Oracle', 'Node js'])
        ->assertJsonPath('data.keahlian.data', $keahlianTotals);

    expect($response->json('data.kpi.average_score'))->toEqual($averageScore)
        ->and(array_column($response->json('data.questions'), 'correct_total'))->toBe($correctTotals)
        ->and($response->json('data.departemen'))->toHaveCount(1)
        ->and($response->json('data.departemen.0.name'))->toBe($departemen)
        ->and($response->json('data.departemen.0.average_score'))->toEqual($averageScore);
})->with([
    'Agus' => ['Agus', 'SUPPORT', 2, 2, 100.00, [2, 2, 2, 2, 2], [2, 1, 1, 0, 1]],
    'Bayu' => ['Bayu', 'PRODUCTION', 2, 0, 60.00, [2, 0, 2, 2, 0], [1, 0, 2, 0, 1]],
    'Basuki' => ['Basuki', 'SALES', 19, 6, 70.53, [15, 8, 19, 17, 8], [9, 6, 13, 4, 6]],
    'Irfan' => ['Irfan', 'FACTORY', 14, 8, 82.86, [12, 10, 14, 14, 8], [4, 9, 5, 5, 8]],
    'Joni' => ['Joni', 'IT', 19, 8, 72.63, [14, 9, 19, 15, 12], [6, 11, 9, 5, 10]],
    'Ayu' => ['Ayu', 'AUDIT', 22, 12, 80.00, [18, 14, 22, 19, 15], [9, 12, 8, 8, 13]],
    'Nadia' => ['Nadia', 'HR', 11, 5, 76.36, [10, 5, 11, 10, 6], [4, 6, 3, 6, 7]],
]);

it('shows only their own data to a non-manager', function () {
    $dani = AuthAccount::where('username', 'Dani')->firstOrFail();
    $ownKeahlianIds = Pegawai::findOrFail($dani->pegawaiid)->keahlianIds();

    $response = $this->actingAs($dani)
        ->getJson(route('dashboard.data'))
        ->assertOk()
        ->assertJsonPath('data.scope.label', 'Data pribadi - Dani (Departemen HR)')
        ->assertJsonPath('data.kpi.pegawai_total', 1)
        ->assertJsonCount(1, 'data.departemen')
        ->assertJsonPath('data.departemen.0.name', 'HR')
        ->assertJsonPath('data.departemen.0.pegawai_total', 1);

    expect($response->json('data.kpi.perfect_total'))->toBeLessThanOrEqual(1)
        ->and(array_column($response->json('data.questions'), 'correct_total'))->each->toBeLessThanOrEqual(1)
        ->and($response->json('data.keahlian.data'))->toBe(
            array_map(fn (int $id): int => (int) in_array($id, $ownKeahlianIds, true), [1, 2, 3, 4, 5]),
        );
});

it('excludes a soft deleted subordinate from the manager dashboard', function () {
    Pegawai::whereKey(6)->update(['active' => Pegawai::STATUS_INACTIVE]);

    $this->actingAs(AuthAccount::where('username', 'Nadia')->firstOrFail())
        ->getJson(route('dashboard.data'))
        ->assertOk()
        ->assertJsonPath('data.kpi.pegawai_total', 10);
});
