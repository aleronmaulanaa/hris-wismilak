@props(['colspan'])

{{-- Baris sementara selama data tabel dimuat; diganti isi tabel oleh JS halaman. --}}
<tr>
    <td colspan="{{ $colspan }}" class="text-center text-body-secondary py-4" role="status">
        <span class="spinner-border spinner-border-sm text-brand me-2" aria-hidden="true"></span>Memuat data...
    </td>
</tr>
