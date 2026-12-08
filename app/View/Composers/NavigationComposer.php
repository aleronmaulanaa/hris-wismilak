<?php

namespace App\View\Composers;

use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Menyiapkan data navbar sebelum layout dirender, agar query relasi
 * (pegawai → jabatan) terjadi di sini, bukan dipicu dari Blade.
 */
class NavigationComposer
{
    public function compose(View $view): void
    {
        $view->with('isManager', Auth::user()?->isManager() ?? false);
    }
}
