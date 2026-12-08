@props(['id', 'title', 'confirmLabel' => 'Ya', 'cancelLabel' => 'Batal'])

{{-- Modal konfirmasi umum; isi pesan lewat slot, tombol konfirmasi ditandai data-confirm-button. --}}
<div class="modal fade" id="{{ $id }}" tabindex="-1" aria-labelledby="{{ $id }}-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="{{ $id }}-title">{{ $title }}</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">{{ $slot }}</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">{{ $cancelLabel }}</button>
                <button type="button" class="btn btn-danger" data-confirm-button>{{ $confirmLabel }}</button>
            </div>
        </div>
    </div>
</div>
