@php
    $tanggal = $tanggal ?? now()->toDateString();
    $absensiList = $absensiList ?? collect();
    $total = $total ?? null;

    $tanggalObj = \Carbon\Carbon::parse($tanggal);
    $hariIndo = [
        'Sunday' => 'Minggu',
        'Monday' => 'Senin',
        'Tuesday' => 'Selasa',
        'Wednesday' => 'Rabu',
        'Thursday' => 'Kamis',
        'Friday' => 'Jumat',
        'Saturday' => 'Sabtu',
    ];

    $hari = $hariIndo[$tanggalObj->format('l')] ?? $tanggalObj->format('l');

    $karyawanAktif = \App\Models\Karyawan::where('status_aktif', 1)
        ->orderBy('nama')
        ->get(['id_karyawan', 'nama']);

    $absensiByKaryawan = $absensiList->keyBy('id_karyawan');

    $mode = $mode ?? ($absensiList->isNotEmpty() ? 'edit' : 'create');
    $isEdit = $mode === 'edit';
    $formAction = $isEdit
        ? route('manajer.absensi.update')
        : route('manajer.absensi.store');
@endphp

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h5 class="mb-1">
                <i class="fas fa-user-clock me-2"></i>
                Absensi Tanggal {{ $hari }}, {{ $tanggalObj->format('d M Y') }}
            </h5>
            <small class="text-muted">
                @if ($isEdit)
                    Perbarui absensi karyawan untuk tanggal ini.
                @else
                    Isi absensi karyawan untuk tanggal ini.
                @endif
            </small>
        </div>
        <div class="text-end">
            @if ($total)
                <div class="small text-muted">
                    Total: <strong>{{ (int) $total->total }}</strong>
                    &nbsp;|&nbsp;
                    Hadir: <strong class="text-success">{{ (int) $total->hadir }}</strong>
                    &nbsp;|&nbsp;
                    Tidak Hadir: <strong class="text-danger">{{ (int) $total->tidak_hadir }}</strong>
                </div>
            @endif
            <a href="{{ route('manajer.absensi') }}" class="btn btn-outline-secondary btn-sm mt-2">
                <i class="fas fa-arrow-left me-1"></i> Kembali ke Riwayat
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form id="absensiForm" method="POST" action="{{ $formAction }}" enctype="multipart/form-data">
                @csrf

                <div class="row mb-4">
                    <div class="col-md-4">
                        <label for="tanggal_absensi" class="form-label fw-semibold">
                            <i class="fas fa-calendar-alt me-2"></i>Tanggal Absensi
                        </label>
                        <input
                            type="date"
                            class="form-control"
                            id="tanggal_absensi"
                            name="tanggal_absensi"
                            value="{{ $tanggalObj->toDateString() }}"
                            max="{{ now()->toDateString() }}"
                            required
                        >
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 4%">No</th>
                                <th style="width: 26%">Nama Karyawan</th>
                                <th style="width: 8%">Hadir</th>
                                <th style="width: 14%">Jam Masuk</th>
                                <th style="width: 13%">Jenis Absen</th>
                                <th style="width: 20%">Keterangan</th>
                                <th style="width: 15%">Bukti Sakit</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($karyawanAktif as $index => $karyawan)
                                @php
                                    /** @var \App\Models\Absensi|null $absensi */
                                    $absensi = $absensiByKaryawan->get($karyawan->id_karyawan);
                                    $isHadir = $absensi ? $absensi->status_hadir === 'hadir' : true;
                                    $jamMasuk = $absensi && $absensi->jam_masuk
                                        ? \Carbon\Carbon::parse($absensi->jam_masuk)->format('H:i')
                                        : '08:00';
                                    $jenisAbsen = $absensi->jenis_absen ?? 'alpha';
                                @endphp
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $karyawan->nama }}</td>
                                    <td class="text-center">
                                        <input
                                            type="checkbox"
                                            class="form-check-input absensi-hadir-checkbox"
                                            name="hadir[{{ $karyawan->id_karyawan }}]"
                                            value="1"
                                            {{ $isHadir ? 'checked' : '' }}
                                        >
                                    </td>
                                    <td>
                                        <input
                                            type="time"
                                            class="form-control form-control-sm"
                                            name="jam_masuk[{{ $karyawan->id_karyawan }}]"
                                            value="{{ $jamMasuk }}"
                                        >
                                    </td>
                                    <td>
                                        <div
                                            class="jenis-absen-wrapper"
                                            data-karyawan-id="{{ $karyawan->id_karyawan }}"
                                            @if ($isHadir) style="display: none;" @endif
                                        >
                                            <select
                                                class="form-select form-select-sm jenis-absen-select"
                                                name="jenis_absen[{{ $karyawan->id_karyawan }}]"
                                                @if ($isHadir) disabled @endif
                                            >
                                                <option value="alpha" {{ $jenisAbsen === 'alpha' ? 'selected' : '' }}>Alpha</option>
                                                <option value="sakit" {{ $jenisAbsen === 'sakit' ? 'selected' : '' }}>Sakit</option>
                                                <option value="izin" {{ $jenisAbsen === 'izin' ? 'selected' : '' }}>Izin</option>
                                                <option value="cuti" {{ $jenisAbsen === 'cuti' ? 'selected' : '' }}>Cuti</option>
                                            </select>
                                        </div>
                                    </td>
                                    <td>
                                        <input
                                            type="text"
                                            class="form-control form-control-sm"
                                            name="keterangan[{{ $karyawan->id_karyawan }}]"
                                            value="{{ $absensi->keterangan_absen ?? '' }}"
                                            placeholder="Keterangan (opsional)"
                                        >
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            @if (!empty($absensi?->bukti_sakit_url))
                                                <button
                                                    type="button"
                                                    class="btn btn-info btn-sm btn-bukti-upload"
                                                    title="Lihat / Ubah Bukti Sakit"
                                                    data-karyawan-id="{{ $karyawan->id_karyawan }}"
                                                    data-karyawan-nama="{{ $karyawan->nama }}"
                                                    data-existing-url="{{ $absensi->bukti_sakit_url }}"
                                                >
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            @else
                                                <button
                                                    type="button"
                                                    class="btn btn-outline-secondary btn-sm btn-bukti-upload"
                                                    title="Upload Bukti Sakit"
                                                    data-karyawan-id="{{ $karyawan->id_karyawan }}"
                                                    data-karyawan-nama="{{ $karyawan->nama }}"
                                                    data-existing-url=""
                                                >
                                                    <i class="fas fa-file-medical"></i>
                                                </button>
                                            @endif
                                        </div>

                                        <input
                                            type="file"
                                            class="d-none bukti-sakit-input"
                                            name="bukti_sakit[{{ $karyawan->id_karyawan }}]"
                                            accept="image/*,.pdf"
                                        >
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        Tidak ada karyawan aktif.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-4">
                    <div class="text-muted small">
                        <i class="fas fa-info-circle me-1"></i>
                        Centang "Hadir" dan isi jam masuk untuk karyawan yang masuk kerja.
                        Untuk yang tidak hadir, kosongkan centang dan pilih jenis absen yang sesuai.
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('manajer.absensi') }}" class="btn btn-light border">
                            <i class="fas fa-arrow-left me-1"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>
                            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Absensi' }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Upload / Preview Bukti Sakit -->
<div class="modal fade" id="buktiSakitModal" tabindex="-1" aria-labelledby="buktiSakitModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 15px; overflow: hidden;">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="buktiSakitModalTitle">Bukti Sakit</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="background-color: #fafbfc;">
                <div id="buktiSakitPreviewContainer" class="text-center mb-3 d-none">
                    <img
                        id="buktiSakitPreviewImage"
                        src=""
                        alt="Preview Bukti Sakit"
                        class="img-fluid rounded shadow-sm mb-2"
                        style="max-height: 320px; object-fit: contain;"
                    >
                    <p id="buktiSakitPreviewInfo" class="small text-muted mb-0"></p>
                </div>

                <div class="text-center mt-3">
                    <button type="button" class="btn btn-primary" id="buktiSakitChooseFileBtn">
                        <i class="fas fa-upload me-1"></i> Pilih File
                    </button>
                    <button type="button" class="btn btn-outline-danger ms-2 d-none" id="buktiSakitDeleteFileBtn">
                        <i class="fas fa-trash me-1"></i> Hapus File
                    </button>
                </div>
            </div>
            <div class="modal-footer border-0 justify-content-end" style="background-color: #ffffff;">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('absensiForm');
            if (!form) {
                return;
            }

            const tanggalInput = document.getElementById('tanggal_absensi');
            const totalKaryawan = {{ $karyawanAktif->count() }};
            const isEdit = {{ $isEdit ? 'true' : 'false' }};

            const buktiModalEl = document.getElementById('buktiSakitModal');
            const buktiModalTitle = document.getElementById('buktiSakitModalTitle');
            const buktiPreviewContainer = document.getElementById('buktiSakitPreviewContainer');
            const buktiPreviewImage = document.getElementById('buktiSakitPreviewImage');
            const buktiPreviewInfo = document.getElementById('buktiSakitPreviewInfo');
            const buktiChooseBtn = document.getElementById('buktiSakitChooseFileBtn');
            const buktiDeleteBtn = document.getElementById('buktiSakitDeleteFileBtn');

            let buktiModalInstance = null;
            let currentBuktiInput = null;

            if (buktiModalEl && window.bootstrap && window.bootstrap.Modal) {
                if (typeof bootstrap.Modal.getOrCreateInstance === 'function') {
                    buktiModalInstance = bootstrap.Modal.getOrCreateInstance(buktiModalEl);
                } else {
                    buktiModalInstance = new bootstrap.Modal(buktiModalEl);
                }
            }

            function updateJenisAbsenVisibility(checkbox) {
                if (!checkbox) {
                    return;
                }

                const row = checkbox.closest('tr');
                if (!row) {
                    return;
                }

                const wrapper = row.querySelector('.jenis-absen-wrapper');
                const select = row.querySelector('.jenis-absen-select');

                if (!wrapper || !select) {
                    return;
                }

                if (checkbox.checked) {
                    wrapper.style.display = 'none';
                    select.disabled = true;
                } else {
                    wrapper.style.display = '';
                    select.disabled = false;
                }
            }

            const hadirCheckboxes = document.querySelectorAll('.absensi-hadir-checkbox');
            if (hadirCheckboxes.length) {
                hadirCheckboxes.forEach(function (checkbox) {
                    updateJenisAbsenVisibility(checkbox);

                    checkbox.addEventListener('change', function () {
                        updateJenisAbsenVisibility(this);
                    });
                });
            }

            function resetBuktiPreview() {
                if (buktiPreviewContainer) {
                    buktiPreviewContainer.classList.add('d-none');
                }
                if (buktiPreviewImage) {
                    buktiPreviewImage.src = '';
                }
                if (buktiPreviewInfo) {
                    buktiPreviewInfo.textContent = '';
                }
                if (buktiDeleteBtn) {
                    buktiDeleteBtn.classList.add('d-none');
                }
            }

            function showImagePreviewFromFile(file) {
                if (!file || !buktiPreviewContainer) {
                    return;
                }

                buktiPreviewContainer.classList.remove('d-none');

                if (buktiPreviewInfo) {
                    buktiPreviewInfo.textContent = file.name;
                }

                if (buktiDeleteBtn) {
                    buktiDeleteBtn.classList.remove('d-none');
                }

                if (!buktiPreviewImage) {
                    return;
                }

                if (file.type && file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        buktiPreviewImage.src = e.target.result || '';
                    };
                    reader.readAsDataURL(file);
                } else {
                    buktiPreviewImage.src = '';
                }
            }

            function openBuktiModalForRow(button) {
                if (!buktiModalInstance || !buktiModalEl) {
                    return;
                }

                const row = button.closest('tr');
                if (!row) {
                    return;
                }

                currentBuktiInput = row.querySelector('.bukti-sakit-input');
                if (!currentBuktiInput) {
                    return;
                }

                const nama = button.dataset.karyawanNama || '';
                const existingUrl = button.dataset.existingUrl || '';

                if (buktiModalTitle) {
                    buktiModalTitle.textContent = nama ? 'Bukti Sakit - ' + nama : 'Bukti Sakit';
                }

                resetBuktiPreview();

                if (currentBuktiInput.files && currentBuktiInput.files[0]) {
                    showImagePreviewFromFile(currentBuktiInput.files[0]);
                } else if (existingUrl && buktiPreviewImage && buktiPreviewContainer) {
                    buktiPreviewImage.src = existingUrl;
                    buktiPreviewContainer.classList.remove('d-none');
                    if (buktiPreviewInfo) {
                        buktiPreviewInfo.textContent = 'Bukti sakit yang sudah tersimpan.';
                    }
                    if (buktiDeleteBtn) {
                        buktiDeleteBtn.classList.remove('d-none');
                    }
                }

                buktiModalInstance.show();
            }

            document.querySelectorAll('.btn-bukti-upload').forEach(function (button) {
                button.addEventListener('click', function () {
                    openBuktiModalForRow(this);
                });
            });

            if (buktiChooseBtn) {
                buktiChooseBtn.addEventListener('click', function () {
                    if (currentBuktiInput) {
                        currentBuktiInput.click();
                    }
                });
            }

            document.querySelectorAll('.bukti-sakit-input').forEach(function (input) {
                input.addEventListener('change', function () {
                    const row = this.closest('tr');
                    const btn = row ? row.querySelector('.btn-bukti-upload') : null;

                    if (!this.files || !this.files[0]) {
                        resetBuktiPreview();

                        if (btn && !btn.dataset.existingUrl) {
                            btn.classList.remove('btn-success');
                            btn.classList.remove('btn-info');
                            btn.classList.add('btn-outline-secondary');
                            btn.innerHTML = '<i class="fas fa-file-medical"></i>';
                            btn.title = 'Upload Bukti Sakit';
                        }

                        return;
                    }

                    showImagePreviewFromFile(this.files[0]);

                    if (btn) {
                        btn.classList.remove('btn-outline-secondary');
                        btn.classList.remove('btn-info');
                        btn.classList.add('btn-success');
                        btn.innerHTML = '<i class="fas fa-check"></i>';
                        btn.title = 'Bukti sakit sudah dipilih';
                    }
                });
            });

            if (buktiDeleteBtn) {
                buktiDeleteBtn.addEventListener('click', function () {
                    if (currentBuktiInput) {
                        const row = currentBuktiInput.closest('tr');
                        const btn = row ? row.querySelector('.btn-bukti-upload') : null;

                        currentBuktiInput.value = '';

                        if (btn && !btn.dataset.existingUrl) {
                            btn.classList.remove('btn-success');
                            btn.classList.remove('btn-info');
                            btn.classList.add('btn-outline-secondary');
                            btn.innerHTML = '<i class="fas fa-file-medical"></i>';
                            btn.title = 'Upload Bukti Sakit';
                        }
                    }

                    resetBuktiPreview();
                });
            }

            form.addEventListener('submit', function (e) {
                if (form.dataset.confirmed === 'true') {
                    return;
                }

                e.preventDefault();

                const rawDate = tanggalInput ? (tanggalInput.value || '') : '';
                const tanggalText = rawDate || '{{ $tanggalObj->toDateString() }}';

                const messageLines = [
                    'Apakah Anda yakin ingin ' + (isEdit ? 'memperbarui' : 'menyimpan') + ' absensi untuk tanggal berikut?',
                    '',
                    'Tanggal : ' + tanggalText,
                    'Total Karyawan : ' + totalKaryawan,
                ];

                const doSubmit = function () {
                    form.dataset.confirmed = 'true';
                    form.submit();
                };

                if (typeof window.showConfirm === 'function') {
                    window.showConfirm({
                        type: isEdit ? 'update' : 'create',
                        title: isEdit ? 'Konfirmasi Update Absensi' : 'Konfirmasi Input Absensi',
                        message: messageLines.join('\n'),
                        confirmLabel: 'Simpan',
                        onConfirm: doSubmit,
                    });
                } else {
                    if (confirm('Apakah Anda yakin ingin ' + (isEdit ? 'memperbarui' : 'menyimpan') + ' absensi ini?')) {
                        doSubmit();
                    }
                }
            });
        });
    </script>
@endpush
