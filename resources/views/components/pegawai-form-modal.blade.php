@use('App\Models\Pegawai')
@props(['departemenList', 'keahlianList', 'genderLabels'])

{{-- Form tambah/ubah pegawai. Satu form dipakai untuk keduanya; mode diatur oleh pegawai.js. --}}
<div class="modal fade" id="pegawai-modal" tabindex="-1" aria-labelledby="pegawai-modal-title" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable modal-fullscreen-sm-down">
        <form class="modal-content" id="pegawai-form" novalidate>
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="pegawai-modal-title">Tambah Pegawai</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="pegawai-name" class="form-label">Nama</label>
                        <input type="text" class="form-control" id="pegawai-name" name="name"
                               maxlength="{{ Pegawai::NAME_MAX_LENGTH }}" required>
                        <div class="invalid-feedback" data-error-for="name"></div>
                    </div>

                    <div class="col-md-6">
                        <span class="form-label d-block">Gender</span>
                        @foreach ($genderLabels as $code => $label)
                            <div class="form-check form-check-inline mt-1">
                                <input class="form-check-input" type="radio" name="gender" id="pegawai-gender-{{ $code }}" value="{{ $code }}">
                                <label class="form-check-label" for="pegawai-gender-{{ $code }}">{{ $label }}</label>
                            </div>
                        @endforeach
                        <div class="invalid-feedback" data-error-for="gender"></div>
                    </div>

                    <div class="col-12">
                        <label for="pegawai-jabatan" class="form-label">Jabatan</label>
                        <select class="form-select" id="pegawai-jabatan" name="jabatanid" required>
                            <option value="">Pilih jabatan</option>
                            @foreach ($departemenList as $departemen)
                                @if ($departemen->jabatan->isNotEmpty())
                                    <optgroup label="{{ $departemen->name }}">
                                        @foreach ($departemen->jabatan as $jabatan)
                                            <option value="{{ $jabatan->id }}">{{ $jabatan->name }}</option>
                                        @endforeach
                                    </optgroup>
                                @endif
                            @endforeach
                        </select>
                        <div class="invalid-feedback" data-error-for="jabatanid"></div>
                    </div>

                    <div class="col-12">
                        <label for="pegawai-address" class="form-label">Alamat</label>
                        <input type="text" class="form-control" id="pegawai-address" name="address"
                               maxlength="{{ Pegawai::ADDRESS_MAX_LENGTH }}" required>
                        <div class="form-text text-end"><span id="pegawai-address-counter">0</span>/{{ Pegawai::ADDRESS_MAX_LENGTH }} karakter</div>
                        <div class="invalid-feedback" data-error-for="address"></div>
                    </div>

                    <div class="col-12">
                        <span class="form-label d-block">Keahlian</span>
                        @foreach ($keahlianList as $keahlian)
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="keahlian" id="pegawai-keahlian-{{ $keahlian->id }}" value="{{ $keahlian->id }}">
                                <label class="form-check-label" for="pegawai-keahlian-{{ $keahlian->id }}">{{ $keahlian->name }}</label>
                            </div>
                        @endforeach
                        <div class="invalid-feedback" data-error-for="keahlian"></div>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-brand" id="btn-save-pegawai">Simpan</button>
            </div>
        </form>
    </div>
</div>
