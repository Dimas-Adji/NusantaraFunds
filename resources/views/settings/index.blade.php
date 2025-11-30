@extends('layouts.dashboard')

@php
    $activePage = 'pengaturan';
@endphp

@push('styles')
<style>
  /* === Corporate polished theme (match sidebar: dark navy + orange accent) === */
  :root{
    --navy-900: var(--primary); /* selaraskan dengan sidebar/global primary */
    --navy-800: #34495e;
    --accent: var(--secondary); /* gunakan accent global */
    --muted: #6c757d;
    --surface: #fbfcfd;
    --card-shadow: 0 10px 30px rgba(17,24,39,.06);
    --radius-xl: 14px;
    --radius-lg: 10px;
  }

  /* Reset & container */
  .container-fluid.py-4 { padding-top: 1.75rem; padding-bottom: 1.75rem; }

  /* Cards */
  .card { border-radius: var(--radius-lg); border: 1px solid rgba(16,24,32,.04); background: #fff; box-shadow: 0 6px 22px rgba(16,24,32,.04); }
  .profile-card { overflow: visible; border-radius: var(--radius-xl); box-shadow: var(--card-shadow); }

  /* Left panel (profile info) */
  .profile-left {
    background: #ffffffff;
    color: #2c3e50;
    padding: 28px;
    border-radius: var(--radius-xl);
    text-align: center;
    position: relative;
    overflow: visible;
  }
  .profile-left .brand { display:block; font-weight:800; letter-spacing:.4px; color:#fff; margin-top:6px; }

  /* Avatar */
  .avatar-ring { display:inline-block; position:relative; margin-top:-56px; }
  .avatar {
    width:150px; height:150px; object-fit:cover; border-radius:50%;
    border:6px solid rgba(255,255,255,.06); box-shadow: 0 12px 30px rgba(2,6,23,.28); background:#fff;
  }
  .camera-btn {
    position:absolute; right: -6px; bottom: -6px;
    width:44px; height:44px; border-radius:50%;
    background: var(--accent); color:#102027; display:flex; align-items:center; justify-content:center;
    border:4px solid rgba(255,255,255,.06); box-shadow:0 8px 20px rgba(0,0,0,.18); cursor:pointer;
  }

  .profile-name { font-weight:700; font-size:1.125rem; margin-top:.6rem; }
  .profile-role {
    display:inline-block;
    padding:6px 12px;
    border-radius:999px;
    background:#f1f3f5; /* putih sedikit gelap */
    color:#2c3e50;      /* teks gelap */
    font-size:.85rem;
    margin-top:.4rem;
  }

  .profile-stats { margin-top:14px; }
  .stat-item { display:inline-block; margin:0 10px; text-align:center; }
  .stat-value { font-weight:700; font-size:1rem; color:var(--navy-900); }
  .stat-label { color: var(--muted); font-size:.82rem; margin-top:2px; }

  /* Right panel (forms) */
  .profile-body { padding: 22px; background: var(--surface); border-radius: var(--radius-lg); }
  .section-title { font-weight:700; color:var(--navy-900); display:flex; gap:.5rem; align-items:center; font-size:1rem; }
  .section-sub { color:var(--muted); font-size:.92rem; margin-top:.25rem; }

  /* Form styling */
  .form-label { color:#2c3e50; font-weight:600; font-size:.92rem; }
  .form-control { border-radius:10px; border:1px solid #e6e9ee; padding:.6rem .75rem; box-shadow:none; }
  .form-control:focus { border-color: var(--navy-900); box-shadow: 0 6px 18px rgba(34,52,68,.06); outline: none; }
  .input-group-text { background: transparent; border: 0; color: var(--muted); }

  .password-toggle-wrapper { position: relative; }
  .password-toggle-input { padding-right: 2.5rem; }
  .password-toggle-wrapper .toggle-password-btn {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    border: none;
    background: transparent;
    color: var(--muted);
    padding: 6px;
    border-radius: 50%;
    z-index: 3;
    transition: color 0.3s ease;
  }
  .password-toggle-wrapper .toggle-password-btn:focus { box-shadow: none; }
  .password-toggle-wrapper .toggle-password-btn:hover {
    color: var(--navy-900);
  }

  .btn-primary {
    background-color: #0d6efd;
    border-color: #0d6efd;
    color:#fff;
    border-radius:10px;
    padding:.5rem .9rem;
    font-weight:700;
  }
  .btn-outline-secondary { border-radius:10px; padding:.45rem .75rem; }

  /* Password card hidden by default (script toggles d-none) */
  #passwordCard { transition: all .18s ease; }

  /* Modal tweaks */
  .modal-content { border-radius:12px; }

  /* Responsiveness */
  @media (max-width: 991px) {
    .avatar { width:120px; height:120px; }
    .profile-left { padding:20px; margin-top:8px; }
  }
</style>
@endpush

@section('content')
<div class="container-fluid py-4">
  <div class="row gx-4 gy-4">
    <!-- LEFT: Profile summary -->
    <div class="col-lg-4">
      <div class="profile-card">
        <div class="profile-left">
          <!-- floating avatar (overlap card edge) -->
          <div class="avatar-ring" aria-hidden="true">
            <img id="profilePicturePreview" src="{{ $user->foto_profil_url }}" alt="Foto Profil" class="avatar">
            <button type="button" id="changePictureBtn" class="camera-btn" title="Ubah Foto">
              <i class="fas fa-camera"></i>
            </button>
          </div>

          <div class="mt-3">
            <div class="profile-name">{{ $user->full_name }}</div>
            <div class="profile-role">{{ ucfirst($user->role) }}</div>
            <div class="profile-username muted" style="margin-top:6px;">{{ $user->username ?? '' }}</div>
          </div>

          <div class="profile-stats">
            <div class="stat-item">
              <div class="stat-value">{{ optional($user->tanggal_daftar)->format('d M Y') }}</div>
              <div class="stat-label">Bergabung</div>
            </div>
            <div class="stat-item">
              <div class="stat-value">{{ $user->orders_count ?? '—' }}</div>
              <div class="stat-label">Pesanan</div>
            </div>
          </div>

          <div class="mt-4 d-flex justify-content-center gap-2">
            <button id="editProfileBtn" class="btn btn-sm btn-outline-secondary"><i class="fas fa-edit me-1"></i> Edit Profil</button>
            <button id="changePasswordBtn" class="btn btn-sm btn-primary"><i class="fas fa-key me-1"></i> Ganti Password</button>
          </div>
        </div>
      </div>

      <!-- hidden global file input used by script (keep name/id) -->
      <input type="file" name="foto_profil" id="foto_profil" accept="image/*" class="d-none">
    </div>

    <!-- RIGHT: Forms -->
    <div class="col-lg-8">
      <div class="card">
        <div class="card-body profile-body">

          <div class="d-flex justify-content-between align-items-start mb-3">
            <div>
              <div class="section-title"><i class="fas fa-user-circle"></i> Informasi Profil</div>
            </div>

            <div class="d-flex gap-2 align-items-center">
              <!-- Small contextual tabs (visual only) -->
              <button class="btn btn-sm btn-outline-secondary me-1" type="button" id="tabProfileBtn">Profil</button>
              <button class="btn btn-sm btn-outline-secondary" type="button" id="tabPasswordBtn">Password</button>
            </div>
          </div>

          {{-- Alerts: hanya tampilkan error, sukses sudah via modal global --}}
          @if ($errors->any())
            <div class="alert alert-danger">
              <ul class="mb-0">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          {{-- PROFILE FORM --}}
          <div id="panelProfile">
            <form id="profileForm" method="POST" action="{{ route('settings.update-profile') }}" enctype="multipart/form-data" novalidate>
              @csrf

              <div class="row g-3">
                <div class="col-md-6">
                  <label for="nama_depan" class="form-label">Nama Depan</label>
                  <input type="text" class="form-control" id="nama_depan" name="nama_depan" value="{{ old('nama_depan', $user->nama_depan) }}" required>
                </div>

                <div class="col-md-6">
                  <label for="nama_belakang" class="form-label">Nama Belakang</label>
                  <input type="text" class="form-control" id="nama_belakang" name="nama_belakang" value="{{ old('nama_belakang', $user->nama_belakang) }}">
                </div>

                <div class="col-md-6">
                  <label for="username" class="form-label">Username</label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-at"></i></span>
                    <input type="text" class="form-control" id="username" name="username" value="{{ old('username', $user->username) }}" required>
                  </div>
                </div>

                <div class="col-md-6">
                  <label for="email" class="form-label">Email</label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                    <input type="email" class="form-control" id="email" value="{{ $user->email }}" disabled>
                  </div>
                  <small class="text-muted">Email tidak dapat diubah</small>
                </div>

                <div class="col-md-6">
                  <label for="no_hp" class="form-label">Nomor HP</label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-phone"></i></span>
                    <input type="tel" class="form-control" id="no_hp" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}">
                  </div>
                </div>

                <div class="col-12">
                  <label for="alamat" class="form-label">Alamat</label>
                  <textarea class="form-control" id="alamat" name="alamat" rows="3">{{ old('alamat', $user->alamat) }}</textarea>
                </div>
              </div>

              <div class="d-flex justify-content-end gap-2 mt-4">
                <button type="button" class="btn btn-outline-secondary d-none" id="cancelEditBtn">Batal</button>
                <button type="button" class="btn btn-primary" id="saveProfileBtn">
                  <i class="fas fa-save me-1"></i> Simpan Perubahan
                </button>
              </div>
            </form>
          </div>

          {{-- PASSWORD PANEL (hidden by default, toggled) --}}
          <div id="panelPassword" class="d-none mt-4">
            <div class="card" style="box-shadow:none;border:1px dashed rgba(16,24,32,.06);">
              <div class="card-body">
                <h6 class="mb-3" style="font-weight:700;color:var(--navy-900)"><i class="fas fa-key me-2"></i> Ubah Password</h6>

                <form id="passwordForm" method="POST" action="{{ route('settings.update-password') }}">
                  @csrf

                  <div class="row g-3">
                    <div class="col-12">
                      <label for="current_password" class="form-label">Password Saat Ini</label>
                      <div class="input-group password-toggle-wrapper">
                        <input type="password" class="form-control password-toggle-input" id="current_password" name="current_password">
                        <button class="password-toggle toggle-password-btn" type="button" data-target="current_password">
                          <i class="fas fa-eye"></i>
                        </button>
                      </div>
                    </div>

                    <div class="col-md-6">
                      <label for="new_password" class="form-label">Password Baru</label>
                      <div class="input-group password-toggle-wrapper">
                        <input type="password" class="form-control password-toggle-input" id="new_password" name="new_password">
                        <button class="password-toggle toggle-password-btn" type="button" data-target="new_password">
                          <i class="fas fa-eye"></i>
                        </button>
                      </div>
                      <small class="text-muted">Minimal 8 karakter</small>
                    </div>

                    <div class="col-md-6">
                      <label for="new_password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                      <div class="input-group password-toggle-wrapper">
                        <input type="password" class="form-control password-toggle-input" id="new_password_confirmation" name="new_password_confirmation">
                        <button class="password-toggle toggle-password-btn" type="button" data-target="new_password_confirmation">
                          <i class="fas fa-eye"></i>
                        </button>
                      </div>
                    </div>
                  </div>

                  <div class="d-flex justify-content-end gap-2 mt-4">
                    <button type="button" class="btn btn-outline-secondary" id="cancelPasswordBtn">Batal</button>
                    <button type="button" class="btn btn-primary" id="savePasswordBtn">
                      <i class="fas fa-key me-1"></i> Update Password
                    </button>
                  </div>
                </form>
              </div>
            </div>
          </div>

        </div> <!-- .profile-body -->
      </div> <!-- .card -->
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script>
(function() {
  // --- preserve all existing IDs and behaviour while enhancing UX/layout ---
  const changePictureBtn = document.getElementById('changePictureBtn');
  const fileInput = document.getElementById('foto_profil');
  const preview = document.getElementById('profilePicturePreview');

  const editProfileBtn = document.getElementById('editProfileBtn');
  const cancelEditBtn = document.getElementById('cancelEditBtn');
  const saveProfileBtn = document.getElementById('saveProfileBtn');
  const profileForm = document.getElementById('profileForm');

  const changePasswordBtn = document.getElementById('changePasswordBtn');
  const panelPassword = document.getElementById('panelPassword');
  const panelProfile = document.getElementById('panelProfile');
  const savePasswordBtn = document.getElementById('savePasswordBtn');
  const passwordForm = document.getElementById('passwordForm');
  const cancelPasswordBtn = document.getElementById('cancelPasswordBtn');

  const tabProfileBtn = document.getElementById('tabProfileBtn');
  const tabPasswordBtn = document.getElementById('tabPasswordBtn');

  const csrfTokenEl = document.querySelector('meta[name="csrf-token"]');
  const csrfToken = csrfTokenEl ? csrfTokenEl.getAttribute('content') : '';

  // open file dialog when clicking camera icon
  if (changePictureBtn && fileInput) {
    changePictureBtn.addEventListener('click', () => fileInput.click());
    fileInput.addEventListener('change', () => {
      if (fileInput.files && fileInput.files[0]) {
        const file = fileInput.files[0];
        // quick client-side validation
        if (!file.type.startsWith('image/')) {
          alert('Pilih file gambar yang valid.');
          fileInput.value = '';
          return;
        }
        if (file.size > 4 * 1024 * 1024) { // 4MB - slightly generous
          alert('Ukuran file maksimal 4MB.');
          fileInput.value = '';
          return;
        }
        const reader = new FileReader();
        reader.onload = (e) => { preview.src = e.target.result; };
        reader.readAsDataURL(file);
      }
    });
  }

  // TAB buttons (visual)
  if (tabProfileBtn) tabProfileBtn.addEventListener('click', () => {
    panelProfile.classList.remove('d-none');
    panelPassword.classList.add('d-none');
  });
  if (tabPasswordBtn) tabPasswordBtn.addEventListener('click', () => {
    panelProfile.classList.add('d-none');
    panelPassword.classList.remove('d-none');
  });

  // Edit profile button: focus first input
  if (editProfileBtn) {
    editProfileBtn.addEventListener('click', () => {
      // ensure profile panel visible
      panelProfile.classList.remove('d-none');
      panelPassword.classList.add('d-none');

      // focus first input
      const first = profileForm.querySelector('input[name="nama_depan"]');
      if (first) first.focus();
    });
  }

  // Toggle password panel from left 'Ganti Password' button
  if (changePasswordBtn) {
    changePasswordBtn.addEventListener('click', () => {
      panelPassword.classList.toggle('d-none');
      if (!panelPassword.classList.contains('d-none')) {
        // focus current password
        const cur = document.getElementById('current_password');
        if (cur) cur.focus();
        panelProfile.classList.add('d-none');
      } else {
        panelProfile.classList.remove('d-none');
      }
    });
  }

  // Cancel password
  if (cancelPasswordBtn) {
    cancelPasswordBtn.addEventListener('click', () => {
      passwordForm.reset();
      panelPassword.classList.add('d-none');
      panelProfile.classList.remove('d-none');
    });
  }

  // Show/hide password buttons
  const togglePasswordButtons = document.querySelectorAll('.toggle-password-btn');
  if (togglePasswordButtons && togglePasswordButtons.length) {
    togglePasswordButtons.forEach(btn => {
      btn.addEventListener('click', () => {
        const targetId = btn.getAttribute('data-target');
        if (!targetId) return;

        const input = document.getElementById(targetId);
        if (!input) return;

        const isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';

        const icon = btn.querySelector('i');
        if (icon) {
          icon.classList.toggle('fa-eye');
          icon.classList.toggle('fa-eye-slash');
        }
      });
    });
  }

  // ======= Deteksi perubahan profil & enable/disable tombol =======
  let initialProfileState = {};
  const profileInputs = profileForm
    ? Array.from(profileForm.querySelectorAll('input[name], textarea[name]'))
        .filter(el => ['nama_depan','nama_belakang','username','no_hp','alamat'].includes(el.name))
    : [];

  if (profileInputs.length) {
    profileInputs.forEach(el => {
      initialProfileState[el.name] = (el.value || '').trim();
    });
  }

  const initialPreviewSrc = preview ? preview.getAttribute('src') : null;

  function hasProfileChanges() {
    let changed = false;
    profileInputs.forEach(el => {
      const current = (el.value || '').trim();
      if (current !== (initialProfileState[el.name] || '')) {
        changed = true;
      }
    });

    if (fileInput && fileInput.files && fileInput.files.length > 0) {
      changed = true;
    }

    return changed;
  }

  function updateProfileButtonsState() {
    if (!saveProfileBtn) return;
    const changed = hasProfileChanges();
    saveProfileBtn.disabled = !changed;
    if (cancelEditBtn) {
      cancelEditBtn.classList.toggle('d-none', !changed);
    }
  }

  if (profileInputs.length && saveProfileBtn) {
    profileInputs.forEach(el => {
      el.addEventListener('input', updateProfileButtonsState);
      el.addEventListener('change', updateProfileButtonsState);
    });
  }

  if (fileInput) {
    fileInput.addEventListener('change', updateProfileButtonsState);
  }

  updateProfileButtonsState();

  if (cancelEditBtn) {
    cancelEditBtn.addEventListener('click', () => {
      profileInputs.forEach(el => {
        el.value = initialProfileState[el.name] || '';
      });
      if (fileInput) {
        fileInput.value = '';
      }
      if (preview && initialPreviewSrc) {
        preview.setAttribute('src', initialPreviewSrc);
      }
      updateProfileButtonsState();
    });
  }

  // ======= Validasi & konfirmasi simpan profil (AJAX) =======
  if (saveProfileBtn) {
    saveProfileBtn.addEventListener('click', () => {
      // basic client-side validation before showing confirm modal
      const username = document.getElementById('username');
      const nama = document.getElementById('nama_depan');
      if (!nama || !nama.value.trim()) { alert('Nama depan tidak boleh kosong.'); return; }
      if (!username || username.value.trim().length < 3) { alert('Username minimal 3 karakter'); return; }
      const doSubmit = () => {
        if (!profileForm) return;

        const url = profileForm.action;
        const formData = new FormData(profileForm);

        if (fileInput && fileInput.files && fileInput.files[0]) {
          formData.append('foto_profil', fileInput.files[0]);
        }

        fetch(url, {
          method: 'POST',
          headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
            ...(csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {}),
          },
          body: formData,
        })
          .then(async (response) => {
            let data = null;
            try {
              data = await response.json();
            } catch (e) {}
            return { ok: response.ok, status: response.status, data };
          })
          .then(({ ok, data }) => {
            if (ok && data && data.success) {
              const info = data.data || {};

              profileInputs.forEach(el => {
                if (info.hasOwnProperty(el.name)) {
                  el.value = info[el.name] ?? '';
                  initialProfileState[el.name] = (el.value || '').trim();
                } else {
                  initialProfileState[el.name] = (el.value || '').trim();
                }
              });

              if (preview && info.foto_profil_url) {
                preview.setAttribute('src', info.foto_profil_url);
              }

              const headerNameEl = document.querySelector('.user-profile .text-end p.fw-bold');
              if (headerNameEl) {
                headerNameEl.textContent = info.full_name || (info.nama_depan + ' ' + (info.nama_belakang || ''));
              }

              const headerImg = document.querySelector('.user-profile img.profile-img');
              if (headerImg && info.foto_profil_url) {
                headerImg.setAttribute('src', info.foto_profil_url);
              }

              if (fileInput) {
                fileInput.value = '';
              }

              if (typeof updateProfileButtonsState === 'function') {
                updateProfileButtonsState();
              }

              if (typeof window.showNotification === 'function') {
                window.showNotification('success', 'Sukses', data.message || 'Profil berhasil diperbarui');
              }
            } else {
              let message = (data && data.message) ? data.message : 'Terjadi kesalahan saat memperbarui profil.';
              if (data && data.errors) {
                const errors = Object.values(data.errors).flat();
                if (errors.length) {
                  message = errors.join('\n');
                }
              }

              if (typeof window.showNotification === 'function') {
                window.showNotification('error', 'Gagal', message);
              } else {
                alert(message);
              }
            }
          })
          .catch(() => {
            if (typeof window.showNotification === 'function') {
              window.showNotification('error', 'Gagal', 'Terjadi kesalahan saat memperbarui profil.');
            } else {
              alert('Terjadi kesalahan saat memperbarui profil.');
            }
          });
      };

      if (typeof window.showConfirm === 'function') {
        window.showConfirm({
          type: 'update',
          title: 'Konfirmasi Perubahan Profil',
          message: 'Simpan perubahan profil?',
          onConfirm: doSubmit,
        });
      } else if (confirm('Simpan perubahan profil?')) {
        doSubmit();
      }
    });
  }

  // ======= Validasi & enable/disable tombol password =======
  const currentPasswordInput = document.getElementById('current_password');
  const newPasswordInput = document.getElementById('new_password');
  const confirmPasswordInput = document.getElementById('new_password_confirmation');

  function updatePasswordButtonState() {
    if (!savePasswordBtn || !currentPasswordInput || !newPasswordInput || !confirmPasswordInput) {
      return;
    }
    const hasAll = currentPasswordInput.value && newPasswordInput.value && confirmPasswordInput.value;
    savePasswordBtn.disabled = !hasAll;
  }

  if (currentPasswordInput && newPasswordInput && confirmPasswordInput) {
    [currentPasswordInput, newPasswordInput, confirmPasswordInput].forEach(el => {
      el.addEventListener('input', updatePasswordButtonState);
      el.addEventListener('change', updatePasswordButtonState);
    });
    updatePasswordButtonState();
  }

  // ======= Save password: validate & open confirm modal (AJAX) =======
  if (savePasswordBtn) {
    savePasswordBtn.addEventListener('click', () => {
      const cur = document.getElementById('current_password').value;
      const np = document.getElementById('new_password').value;
      const nc = document.getElementById('new_password_confirmation').value;
      if (!cur || !np || !nc) { alert('Harap isi semua field password'); return; }
      if (np.length < 8) { alert('Password baru minimal 8 karakter'); return; }
      if (np !== nc) { alert('Konfirmasi password tidak cocok'); return; }
      const doSubmitPassword = () => {
        if (!passwordForm) return;

        const url = passwordForm.action;
        const formData = new FormData(passwordForm);

        fetch(url, {
          method: 'POST',
          headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
            ...(csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {}),
          },
          body: formData,
        })
          .then(async (response) => {
            let data = null;
            try {
              data = await response.json();
            } catch (e) {}
            return { ok: response.ok, status: response.status, data };
          })
          .then(({ ok, data }) => {
            if (ok && data && data.success) {
              passwordForm.reset();
              updatePasswordButtonState();

              if (typeof window.showNotification === 'function') {
                window.showNotification('success', 'Sukses', data.message || 'Password berhasil diperbarui');
              }
            } else {
              let message = (data && data.message) ? data.message : 'Terjadi kesalahan saat memperbarui password.';
              if (data && data.errors) {
                const errors = Object.values(data.errors).flat();
                if (errors.length) {
                  message = errors.join('\n');
                }
              }

              if (typeof window.showNotification === 'function') {
                window.showNotification('error', 'Gagal', message);
              } else {
                alert(message);
              }
            }
          })
          .catch(() => {
            if (typeof window.showNotification === 'function') {
              window.showNotification('error', 'Gagal', 'Terjadi kesalahan saat memperbarui password.');
            } else {
              alert('Terjadi kesalahan saat memperbarui password.');
            }
          });
      };

      if (typeof window.showConfirm === 'function') {
        window.showConfirm({
          type: 'update',
          title: 'Konfirmasi Update Password',
          message: 'Pastikan password baru sudah benar. Lanjutkan?',
          onConfirm: doSubmitPassword,
        });
      } else if (confirm('Update password?')) {
        doSubmitPassword();
      }
    });
  }

  // Accessibility: Enter to submit when focus in profile form
  if (profileForm) {
    profileForm.addEventListener('keydown', (e) => {
      if (e.key === 'Enter') {
        e.preventDefault();
        saveProfileBtn.click();
      }
    });
  }

})();
</script>
@endpush
