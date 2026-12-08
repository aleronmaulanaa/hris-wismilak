<?php

use App\Models\AuthAccount;
use App\Models\Pegawai;

beforeEach(function () {
    $this->seed();
    $this->nadia = AuthAccount::where('username', 'Nadia')->firstOrFail();
});

function validPegawaiPayload(array $overrides = []): array
{
    return array_merge([
        'name' => 'Siti Rahma',
        'gender' => Pegawai::GENDER_WANITA,
        'jabatanid' => 1001,
        'address' => 'Jl Pemuda 10, Surabaya',
        'keahlian' => [5, 1, 3],
    ], $overrides);
}

it('lists only active pegawai with jabatan, departemen and keahlian names', function () {
    $response = $this->getJson(route('pegawai.data'))->assertOk();

    expect($response->json('data'))->toHaveCount(Pegawai::active()->count());
    $response->assertJsonPath('data.0.name', 'Agus')
        ->assertJsonPath('data.0.keahlian', ['Excel', 'Mysql', 'Node js']);
});

it('filters pegawai by departemen and gender', function () {
    $response = $this->getJson(route('pegawai.data', ['departemen' => 1, 'gender' => Pegawai::GENDER_WANITA]))->assertOk();

    expect($response->json('data'))->not->toBeEmpty()
        ->each(fn ($row) => $row->departemen->toBe('HR')->gender->toBe(Pegawai::GENDER_WANITA));
});

it('stores a new active pegawai with cleaned keahlian', function () {
    $this->actingAs($this->nadia)
        ->postJson(route('pegawai.store'), validPegawaiPayload())
        ->assertCreated()
        ->assertJsonPath('message', 'Pegawai berhasil ditambahkan.')
        ->assertJsonPath('data.keahlian', [1, 3, 5]);

    $this->assertDatabaseHas('pegawai', [
        'name' => 'Siti Rahma',
        'gender' => Pegawai::GENDER_WANITA,
        'keahlian' => '1,3,5',
        'active' => Pegawai::STATUS_ACTIVE,
    ]);
});

it('cleans keahlian ids with unique and sort before saving', function () {
    $pegawai = new Pegawai(['keahlian' => ['5', 1, 3, 1]]);

    expect($pegawai->getAttributes()['keahlian'])->toBe('1,3,5')
        ->and($pegawai->keahlianIds())->toBe([1, 3, 5]);
});

it('shows one active pegawai for the edit form', function () {
    $this->actingAs($this->nadia)
        ->getJson(route('pegawai.show', 1))
        ->assertOk()
        ->assertJsonPath('data.name', 'Agus')
        ->assertJsonPath('data.keahlian', [1, 3, 5]);
});

it('updates an existing pegawai', function () {
    $this->actingAs($this->nadia)
        ->putJson(route('pegawai.update', 2), validPegawaiPayload(['name' => 'Bambang Sutrisno', 'keahlian' => [4, 2]]))
        ->assertOk()
        ->assertJsonPath('message', 'Data pegawai berhasil diperbarui.');

    $this->assertDatabaseHas('pegawai', ['id' => 2, 'name' => 'Bambang Sutrisno', 'keahlian' => '2,4']);
});

it('soft deletes pegawai by setting active to 0 and hides it from the list', function () {
    $this->actingAs($this->nadia)
        ->deleteJson(route('pegawai.destroy', 2))
        ->assertOk()
        ->assertJsonPath('message', 'Pegawai berhasil dihapus.');

    $this->assertDatabaseHas('pegawai', ['id' => 2, 'active' => Pegawai::STATUS_INACTIVE]);

    $ids = collect($this->getJson(route('pegawai.data'))->json('data'))->pluck('id');
    expect($ids)->not->toContain(2);
});

it('returns 404 when editing or deleting an inactive pegawai', function () {
    Pegawai::whereKey(2)->update(['active' => Pegawai::STATUS_INACTIVE]);

    $this->actingAs($this->nadia)->getJson(route('pegawai.show', 2))->assertNotFound();
    $this->actingAs($this->nadia)->deleteJson(route('pegawai.destroy', 2))->assertNotFound();
});

it('rejects invalid input with 422', function (string $field, mixed $value) {
    $this->actingAs($this->nadia)
        ->postJson(route('pegawai.store'), validPegawaiPayload([$field => $value]))
        ->assertUnprocessable()
        ->assertJsonValidationErrors(str_starts_with($field, 'keahlian') ? 'keahlian.0' : $field);

    $this->assertDatabaseMissing('pegawai', ['address' => validPegawaiPayload()['address']]);
})->with([
    'gender X' => ['gender', 'X'],
    'address 201 characters' => ['address', str_repeat('a', 201)],
    'unknown keahlian id' => ['keahlian', [99]],
    'name containing digits' => ['name', 'Budi 123'],
    'unknown jabatanid' => ['jabatanid', 9999],
]);

it('rejects write endpoints for guests with 401 json', function (string $method, string $url) {
    $this->json($method, $url, validPegawaiPayload())
        ->assertUnauthorized()
        ->assertJsonPath('message', 'Unauthenticated.');
})->with([
    'show' => ['GET', '/pegawai/1'],
    'store' => ['POST', '/pegawai'],
    'update' => ['PUT', '/pegawai/1'],
    'destroy' => ['DELETE', '/pegawai/1'],
]);

it('renders the pegawai page for guests without manage buttons', function () {
    $this->get(route('pegawai.index'))
        ->assertOk()
        ->assertSee('Daftar Pegawai')
        ->assertDontSee('btn-add-pegawai');
});

it('renders the pegawai page with form modal for logged in users', function () {
    $this->actingAs($this->nadia)
        ->get(route('pegawai.index'))
        ->assertOk()
        ->assertSee('btn-add-pegawai')
        ->assertSee('pegawai-modal');
});
