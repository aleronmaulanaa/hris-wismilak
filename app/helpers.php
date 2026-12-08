<?php

if (! function_exists('asset_v')) {
    /**
     * URL aset lokal + ?v=<waktu ubah file> untuk cache-busting (Asset Versioning).
     * Browser otomatis mengunduh ulang aset hanya ketika file-nya berubah.
     */
    function asset_v(string $path): string
    {
        return asset($path).'?v='.filemtime(public_path($path));
    }
}
