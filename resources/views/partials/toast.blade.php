{{-- Wadah notifikasi; isi toast dibuat dari <template> oleh App.showToast() di app.js. --}}
<div class="toast-container position-fixed bottom-0 end-0 p-3" id="toast-container"></div>

<template id="toast-template">
    <div class="toast align-items-center border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Tutup"></button>
        </div>
    </div>
</template>
