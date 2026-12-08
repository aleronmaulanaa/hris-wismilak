<?php

use App\Models\AuthAccount;
use App\Models\Pegawai;

beforeEach(function () {
    $this->seed();
});

it('shows the login form to a guest', function () {
    $this->get(route('login'))->assertOk()->assertSee('Username');
});

it('logs in with a correct username and password', function () {
    $this->post(route('login.attempt'), ['username' => 'Nadia', 'password' => '123456'])
        ->assertRedirect(route('pegawai.index'));

    $this->assertAuthenticatedAs(AuthAccount::where('username', 'Nadia')->firstOrFail());
});

it('stores the password as a bcrypt hash', function () {
    $password = AuthAccount::where('username', 'Nadia')->value('password');

    expect($password)->not->toBe('123456')
        ->and(password_get_info($password)['algoName'])->toBe('bcrypt');
});

it('rejects a wrong password with a generic message', function () {
    $this->from(route('login'))
        ->post(route('login.attempt'), ['username' => 'Nadia', 'password' => 'salah'])
        ->assertRedirect(route('login'))
        ->assertSessionHasErrors(['username' => 'Username atau password salah.']);

    $this->assertGuest();
});

it('rejects an unknown username with the same generic message', function () {
    $this->post(route('login.attempt'), ['username' => 'TidakAda', 'password' => '123456'])
        ->assertSessionHasErrors(['username' => 'Username atau password salah.']);

    $this->assertGuest();
});

it('requires username and password', function () {
    $this->post(route('login.attempt'), [])->assertSessionHasErrors(['username', 'password']);
});

it('rejects an inactive auth account', function () {
    AuthAccount::where('username', 'Nadia')->update(['active' => AuthAccount::STATUS_INACTIVE]);

    $this->post(route('login.attempt'), ['username' => 'Nadia', 'password' => '123456'])
        ->assertSessionHasErrors('username');

    $this->assertGuest();
});

it('rejects an account whose pegawai is inactive', function () {
    $nadia = AuthAccount::where('username', 'Nadia')->firstOrFail();
    Pegawai::whereKey($nadia->pegawaiid)->update(['active' => Pegawai::STATUS_INACTIVE]);

    $this->post(route('login.attempt'), ['username' => 'Nadia', 'password' => '123456'])
        ->assertSessionHasErrors('username');

    $this->assertGuest();
});

it('logs out and clears the session', function () {
    $nadia = AuthAccount::where('username', 'Nadia')->firstOrFail();

    $this->actingAs($nadia)
        ->withSession(['marker' => 'ada'])
        ->post(route('logout'))
        ->assertRedirect(route('login'))
        ->assertSessionMissing('marker');

    $this->assertGuest();
});
