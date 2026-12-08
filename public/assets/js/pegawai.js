/*
 * Halaman Daftar Pegawai: tabel DataTables + filter, dan CRUD via AJAX (BR-01).
 * Semua URL dibaca dari atribut data-* di #pegawai-page (diisi route() di Blade).
 */
(function ($) {
    'use strict';

    // Penanda id pada URL template, mis. /pegawai/__ID__ → /pegawai/12.
    const ID_PLACEHOLDER = '__ID__';

    const HTTP_UNAUTHORIZED = 401;
    const HTTP_NOT_FOUND = 404;
    const HTTP_UNPROCESSABLE = 422;

    const GENDER_BADGE_CLASSES = {
        P: 'badge-gender-p',
        W: 'badge-gender-w',
    };

    const REQUEST_ERROR_MESSAGES = {
        [HTTP_UNAUTHORIZED]: 'Sesi login berakhir. Silakan login kembali.',
        [HTTP_NOT_FOUND]: 'Data pegawai tidak ditemukan atau sudah dihapus.',
    };

    const DEFAULT_ERROR_MESSAGE = 'Terjadi kesalahan pada server. Silakan coba lagi.';

    // Pesan kosong berupa HTML statis (bukan data pengguna), jadi aman disisipkan DataTables.
    const TABLE_LANGUAGE = {
        search: 'Cari:',
        lengthMenu: 'Tampilkan _MENU_ data',
        info: 'Menampilkan _START_-_END_ dari _TOTAL_ pegawai',
        infoEmpty: 'Tidak ada data',
        infoFiltered: '(disaring dari _MAX_ pegawai)',
        zeroRecords: '<div class="empty-state"><span class="empty-state-title">Pegawai tidak ditemukan</span>'
            + 'Coba ubah kata kunci pencarian atau pilih filter departemen/gender lain.</div>',
        emptyTable: '<div class="empty-state"><span class="empty-state-title">Belum ada pegawai</span>'
            + 'Tidak ada pegawai aktif untuk ditampilkan. Jika filter dipilih, coba ubah departemen/gender.</div>',
        loadingRecords: 'Memuat data...',
        processing: 'Memuat data...',
    };

    const LOADING_LABELS = {
        save: 'Menyimpan...',
        delete: 'Menghapus...',
        edit: 'Memuat...',
    };

    const $page = $('#pegawai-page');
    const $form = $('#pegawai-form');

    const urls = {
        data: $page.data('dataUrl'),
        store: $page.data('storeUrl'),
        show: $page.data('showUrl'),
        update: $page.data('updateUrl'),
        destroy: $page.data('destroyUrl'),
    };

    // Hanya mengatur tampilan tombol; server tetap menolak aksi tulis tanpa login (401).
    const canManage = $page.data('canManage') === true;

    let table = null;
    let editingId = null;
    let deletingId = null;

    function urlFor(template, id) {
        return template.replace(ID_PLACEHOLDER, id);
    }

    function escapeHtml(text) {
        return $('<div>').text(text).html();
    }

    function renderGender(gender, type, row) {
        if (type !== 'display') {
            return row.gender_label;
        }

        return `<span class="badge ${GENDER_BADGE_CLASSES[gender]}">${escapeHtml(row.gender_label)}</span>`;
    }

    function renderKeahlian(names, type) {
        if (type !== 'display') {
            return names.join(', ');
        }

        const badges = names.map((name) => `<span class="badge text-bg-light border">${escapeHtml(name)}</span>`);

        return `<div class="keahlian-badges">${badges.join('')}</div>`;
    }

    function renderActions(id) {
        return `<div class="btn-group btn-group-sm">
            <button type="button" class="btn btn-outline-brand btn-edit" data-id="${id}">Edit</button>
            <button type="button" class="btn btn-outline-danger btn-delete" data-id="${id}">Hapus</button>
        </div>`;
    }

    // Nomor urut mengikuti urutan & pencarian yang aktif. DataTables memakai deferred rendering
    // (baris halaman lain belum dibuat), jadi hanya baris halaman ini yang dinomori,
    // mulai dari posisi awal halaman (page.info().start).
    function numberRows(api) {
        const start = api.page.info().start;

        api.column(0, { search: 'applied', order: 'applied', page: 'current' }).nodes().each(function (cell, index) {
            cell.textContent = start + index + 1;
        });
    }

    function addFilterParams(params) {
        params.departemen = $('#filter-departemen').val();
        params.gender = $('#filter-gender').val();
    }

    function initTable() {
        table = $('#pegawai-table').DataTable({
            ajax: { url: urls.data, data: addFilterParams, dataSrc: 'data' },
            columns: [
                { data: null, orderable: false, searchable: false, defaultContent: '' },
                { data: 'name', render: DataTable.render.text() },
                { data: 'gender', render: renderGender },
                { data: 'jabatan', render: DataTable.render.text() },
                { data: 'departemen', render: DataTable.render.text() },
                // Alamat disembunyikan di layar kecil (kelas col-optional di app.css) agar tabel tetap ringkas.
                { data: 'address', className: 'col-optional', render: DataTable.render.text() },
                { data: 'keahlian', render: renderKeahlian },
                { data: 'id', orderable: false, searchable: false, className: 'text-end', visible: canManage, render: renderActions },
            ],
            // Urutan bawaan mengikuti data dari server (id pegawai).
            order: [],
            processing: true,
            language: TABLE_LANGUAGE,
            drawCallback: function () {
                numberRows(this.api());
            },
        });
    }

    function reloadTable() {
        // null, false = pertahankan halaman tabel yang sedang dibuka.
        table.ajax.reload(null, false);
    }

    function showRequestError(xhr) {
        App.showToast(REQUEST_ERROR_MESSAGES[xhr.status] || DEFAULT_ERROR_MESSAGE, 'error');
    }

    function formModal() {
        return bootstrap.Modal.getOrCreateInstance('#pegawai-modal');
    }

    function deleteModal() {
        return bootstrap.Modal.getOrCreateInstance('#delete-pegawai-modal');
    }

    function updateAddressCounter() {
        $('#pegawai-address-counter').text($('#pegawai-address').val().length);
    }

    function clearErrors() {
        $form.find('.is-invalid').removeClass('is-invalid');
        $form.find('[data-error-for]').removeClass('d-block').text('');
    }

    // Kunci error array dari Laravel berbentuk "keahlian.0", jadi diambil nama field-nya saja.
    function showErrors(errors) {
        $.each(errors, function (key, messages) {
            const field = key.split('.')[0];

            $form.find(`[name="${field}"]`).addClass('is-invalid');
            $form.find(`[data-error-for="${field}"]`).addClass('d-block').text(messages[0]);
        });
    }

    function resetForm() {
        $form[0].reset();
        clearErrors();
        updateAddressCounter();
    }

    function fillForm(pegawai) {
        $('#pegawai-name').val(pegawai.name);
        $form.find(`[name="gender"][value="${pegawai.gender}"]`).prop('checked', true);
        $('#pegawai-jabatan').val(pegawai.jabatanid);
        $('#pegawai-address').val(pegawai.address);
        pegawai.keahlian.forEach(function (keahlianId) {
            $(`#pegawai-keahlian-${keahlianId}`).prop('checked', true);
        });
        updateAddressCounter();
    }

    function collectFormData() {
        return {
            name: $('#pegawai-name').val(),
            gender: $form.find('[name="gender"]:checked').val() || '',
            jabatanid: $('#pegawai-jabatan').val(),
            address: $('#pegawai-address').val(),
            keahlian: $form.find('[name="keahlian"]:checked').map(function () {
                return Number(this.value);
            }).get(),
        };
    }

    function setSaving(isSaving) {
        App.setButtonLoading($('#btn-save-pegawai'), isSaving, LOADING_LABELS.save);
    }

    function openCreateModal() {
        editingId = null;
        resetForm();
        $('#pegawai-modal-title').text('Tambah Pegawai');
        formModal().show();
    }

    function openEditModal($button) {
        const id = $button.data('id');

        App.setButtonLoading($button, true, LOADING_LABELS.edit);
        $.get(urlFor(urls.show, id))
            .done(function (response) {
                editingId = id;
                resetForm();
                fillForm(response.data);
                $('#pegawai-modal-title').text('Ubah Pegawai');
                formModal().show();
            })
            .fail(showRequestError)
            .always(function () {
                App.setButtonLoading($button, false);
            });
    }

    function handleSaveError(xhr) {
        if (xhr.status === HTTP_UNPROCESSABLE) {
            showErrors(xhr.responseJSON.errors);

            return;
        }

        showRequestError(xhr);
    }

    // editingId null = tambah (POST), selain itu ubah (PUT). Data dikirim sebagai JSON
    // agar keahlian terkirim sebagai array angka.
    function savePegawai(event) {
        event.preventDefault();
        clearErrors();
        setSaving(true);

        $.ajax({
            url: editingId === null ? urls.store : urlFor(urls.update, editingId),
            method: editingId === null ? 'POST' : 'PUT',
            contentType: 'application/json',
            data: JSON.stringify(collectFormData()),
        })
            .done(function (response) {
                formModal().hide();
                reloadTable();
                App.showToast(response.message, 'success');
            })
            .fail(handleSaveError)
            .always(function () {
                setSaving(false);
            });
    }

    function openDeleteModal(id, name) {
        deletingId = id;
        $('#delete-pegawai-modal [data-confirm-name]').text(name);
        deleteModal().show();
    }

    function deletePegawai() {
        const $button = $(this);

        App.setButtonLoading($button, true, LOADING_LABELS.delete);
        $.ajax({ url: urlFor(urls.destroy, deletingId), method: 'DELETE' })
            .done(function (response) {
                deleteModal().hide();
                reloadTable();
                App.showToast(response.message, 'success');
            })
            .fail(showRequestError)
            .always(function () {
                App.setButtonLoading($button, false);
            });
    }

    function bindFilterEvents() {
        $('#filter-departemen, #filter-gender').on('change', function () {
            table.ajax.reload();
        });
    }

    function bindManageEvents() {
        $('#btn-add-pegawai').on('click', openCreateModal);
        $form.on('submit', savePegawai);
        $('#pegawai-address').on('input', updateAddressCounter);
        $('#delete-pegawai-modal [data-confirm-button]').on('click', deletePegawai);

        // Tombol di dalam tabel dibuat ulang setiap reload, jadi event didelegasikan ke tabel.
        $('#pegawai-table')
            .on('click', '.btn-edit', function () {
                openEditModal($(this));
            })
            .on('click', '.btn-delete', function () {
                const row = table.row($(this).closest('tr')).data();

                openDeleteModal(row.id, row.name);
            });
    }

    initTable();
    bindFilterEvents();

    if (canManage) {
        bindManageEvents();
    }
})(jQuery);
