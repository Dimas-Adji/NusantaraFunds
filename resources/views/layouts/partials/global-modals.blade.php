    <style>
        /* Checkmark Animation (Green) - Success Notifications */
        .checkmark {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: block;
            stroke-width: 6;
            stroke: #4bb71b;
            stroke-miterlimit: 10;
            margin: 0 auto;
            box-shadow: inset 0px 0px 0px rgba(75, 183, 27, 0.3);
            animation: fill-checkmark .4s ease-in-out .4s forwards, scale-checkmark .3s ease-in-out .9s both;
        }

        .checkmark-circle {
            stroke-dasharray: 166;
            stroke-dashoffset: 166;
            stroke-width: 6;
            stroke-miterlimit: 10;
            stroke: #4bb71b;
            fill: none;
            animation: stroke-checkmark 0.6s cubic-bezier(0.65, 0, 0.45, 1) forwards;
        }

        .checkmark-check {
            transform-origin: 50% 50%;
            stroke-dasharray: 48;
            stroke-dashoffset: 48;
            stroke-width: 6;
            animation: stroke-checkmark 0.3s cubic-bezier(0.65, 0, 0.45, 1) 0.8s forwards;
        }

        @keyframes stroke-checkmark {
            100% {
                stroke-dashoffset: 0;
            }
        }

        @keyframes scale-checkmark {
            0%,
            100% {
                transform: none;
            }
            50% {
                transform: scale3d(1.1, 1.1, 1);
            }
        }

        @keyframes fill-checkmark {
            100% {
                box-shadow: inset 0px 0px 0px 40px rgba(75, 183, 27, 0.1);
            }
        }

        /* Trash Animation (Red) - Delete Notifications */
        .trash-animation {
            width: 80px;
            height: 80px;
            position: relative;
            margin: 0 auto;
            transform: scale(1.5);
        }

        .trash-lid {
            width: 50px;
            height: 10px;
            background-color: #e74c3c;
            border-radius: 5px 5px 0 0;
            position: absolute;
            top: 10px;
            left: 15px;
            transform-origin: left center;
            animation: lid-animation 1s ease-in-out;
        }

        .trash-container {
            width: 50px;
            height: 50px;
            background-color: #e74c3c;
            border-radius: 0 0 5px 5px;
            position: absolute;
            top: 20px;
            left: 15px;
            overflow: hidden;
        }

        .trash-line {
            width: 40px;
            height: 4px;
            background-color: rgba(255, 255, 255, 0.5);
            position: absolute;
            left: 5px;
            animation: line-fall 0.5s ease-in-out;
        }

        .trash-line:nth-child(1) {
            top: 10px;
            animation-delay: 0.3s;
        }

        .trash-line:nth-child(2) {
            top: 20px;
            animation-delay: 0.4s;
        }

        .trash-line:nth-child(3) {
            top: 30px;
            animation-delay: 0.5s;
        }

        @keyframes lid-animation {
            0% {
                transform: rotate(0deg);
            }
            20% {
                transform: rotate(-30deg);
            }
            40% {
                transform: rotate(0deg);
            }
            60% {
                transform: rotate(-15deg);
            }
            80% {
                transform: rotate(0deg);
            }
            100% {
                transform: rotate(0deg);
            }
        }

        @keyframes line-fall {
            0% {
                transform: translateY(-20px);
                opacity: 0;
            }
            100% {
                transform: translateY(0);
                opacity: 1;
            }
        }
    </style>

<!-- Logout Modal -->
<div class="modal fade" id="logoutModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="fas fa-sign-out-alt me-2"></i>Konfirmasi Logout</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <p class="mb-0">Apakah Anda yakin ingin keluar?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form method="POST" action="{{ route('logout') }}" id="logoutForm">
                    @csrf
                    <button type="button" class="btn btn-danger" id="logoutConfirmButton">Logout</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Global Notification Modal -->
<div class="modal fade" id="globalNotificationModal" tabindex="-1" aria-labelledby="globalNotificationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 15px; overflow: hidden;">
            <div class="modal-header border-0" style="padding: 1rem 2rem 0.5rem 2rem;">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center" style="padding: 1rem 2rem 2rem 2rem; background-color: #ffffff;">
                <div id="globalNotificationIcon" class="mb-4" style="font-size: 4rem;"></div>
                <h5 id="globalNotificationTitle" class="mb-3 fw-bold"></h5>
                <p id="globalNotificationMessage" class="mb-0" style="color: #95a5a6; line-height: 1.6;"></p>
            </div>
            <div class="modal-footer border-0 justify-content-center" style="padding: 0 2rem 2rem 2rem;">
                <button type="button" class="btn text-white border-0 shadow-sm px-5 py-2" data-bs-dismiss="modal"
                        style="background: linear-gradient(135deg, #3498db 0%, #2980b9 100%); border-radius: 8px; font-weight: 500;">
                    OK
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Global Confirmation Modal -->
<div class="modal fade" id="globalConfirmModal" tabindex="-1" aria-labelledby="globalConfirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 15px; overflow: hidden;">
            <div class="modal-header text-white position-relative" id="globalConfirmHeader" style="background: linear-gradient(135deg, #e67e22 0%, #d35400 100%); padding: 1.5rem;">
                <div class="d-flex align-items-center">
                    <div class="p-2 rounded-circle me-3" id="globalConfirmIconWrapper" style="background-color: rgba(255,255,255,0.2);">
                        <i class="fas fa-question-circle fs-5"></i>
                    </div>
                    <div>
                        <h5 class="modal-title mb-0" id="globalConfirmTitle">Konfirmasi Aksi</h5>
                        <small class="opacity-75" id="globalConfirmSubtitle">Tindakan ini tidak dapat dibatalkan</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center" style="padding: 2rem; background-color: #fafbfc;">
                <p class="mb-3" id="globalConfirmMessage" style="color: #2c3e50; font-weight: 500;"></p>
            </div>
            <div class="modal-footer border-0" style="padding: 1.5rem 2rem; background-color: #ffffff;">
                <div class="w-100 d-flex justify-content-center gap-3">
                    <button type="button" class="btn btn-light border-0 shadow-sm px-4 py-2" data-bs-dismiss="modal" id="globalConfirmCancelButton" style="color: #2c3e50; border-radius: 8px; font-weight: 500;">
                        <i class="fas fa-times me-2"></i>Batal
                    </button>
                    <button type="button" class="btn text-white border-0 shadow-sm px-4 py-2" id="globalConfirmOkButton"
                            style="background: linear-gradient(135deg, #e67e22 0%, #d35400 100%); border-radius: 8px; font-weight: 500;">
                        <i class="fas fa-check me-2"></i>Lanjutkan
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        window.showNotification = function (type, title, message) {
            const modalEl = document.getElementById('globalNotificationModal');
            if (!modalEl) {
                return;
            }

            const iconEl = document.getElementById('globalNotificationIcon');
            const titleEl = document.getElementById('globalNotificationTitle');
            const messageEl = document.getElementById('globalNotificationMessage');

            if (!iconEl || !titleEl || !messageEl) {
                return;
            }

            iconEl.innerHTML = '';

            if (type === 'success') {
                const lowerMessage = (message || '').toLowerCase();
                const isDelete = lowerMessage.includes('dihapus') || lowerMessage.includes('hapus');

                if (isDelete) {
                    // Ikon hapus: trash dengan animasi CSS
                    iconEl.innerHTML = `
                        <div class="trash-animation">
                            <div class="trash-lid"></div>
                            <div class="trash-container">
                                <div class="trash-line"></div>
                                <div class="trash-line"></div>
                                <div class="trash-line"></div>
                            </div>
                        </div>
                    `;
                } else {
                    // Ikon sukses: SVG checkmark dengan animasi CSS
                    iconEl.innerHTML = `
                        <svg class="checkmark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">
                            <circle class="checkmark-circle" cx="26" cy="26" r="25" fill="none"/>
                            <path class="checkmark-check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8"/>
                        </svg>
                    `;
                }

                titleEl.className = 'mb-3 fw-bold text-success';
            } else if (type === 'error') {
                iconEl.innerHTML = '<i class="fas fa-exclamation-circle fa-3x text-danger animate__animated animate__headShake"></i>';
                titleEl.className = 'mb-3 fw-bold text-danger';
            } else if (type === 'info') {
                iconEl.innerHTML = '<i class="fas fa-info-circle fa-4x text-info"></i>';
                titleEl.className = 'mb-3 fw-bold text-info';
            } else if (type === 'warning') {
                iconEl.innerHTML = '<i class="fas fa-exclamation-triangle fa-4x text-warning"></i>';
                titleEl.className = 'mb-3 fw-bold text-warning';
            } else {
                iconEl.innerHTML = '<i class="fas fa-bell fa-4x text-primary"></i>';
                titleEl.className = 'mb-3 fw-bold';
            }

            titleEl.textContent = title || '';
            messageEl.textContent = message || '';

            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.show();
        };

        window.showConfirm = function (options) {
            const modalEl = document.getElementById('globalConfirmModal');
            if (!modalEl) {
                return;
            }

            const headerEl = document.getElementById('globalConfirmHeader');
            const iconWrapper = document.getElementById('globalConfirmIconWrapper');
            const titleEl = document.getElementById('globalConfirmTitle');
            const subtitleEl = document.getElementById('globalConfirmSubtitle');
            const messageEl = document.getElementById('globalConfirmMessage');
            const okButton = document.getElementById('globalConfirmOkButton');

            if (!headerEl || !iconWrapper || !titleEl || !subtitleEl || !messageEl || !okButton) {
                return;
            }

            const type = options && options.type ? options.type : 'info';

            if (type === 'delete') {
                headerEl.style.background = 'linear-gradient(135deg, #e74c3c 0%, #c0392b 100%)';
                iconWrapper.innerHTML = '<i class="fas fa-exclamation-triangle fs-5"></i>';
                okButton.style.background = 'linear-gradient(135deg, #e74c3c 0%, #c0392b 100%)';
                okButton.innerHTML = '<i class="fas fa-trash me-2"></i>' + (options && options.confirmLabel ? options.confirmLabel : 'Hapus');
            } else if (type === 'create') {
                headerEl.style.background = 'linear-gradient(135deg, #27ae60 0%, #1e8449 100%)';
                iconWrapper.innerHTML = '<i class="fas fa-plus-circle fs-5"></i>';
                okButton.style.background = 'linear-gradient(135deg, #27ae60 0%, #1e8449 100%)';
                okButton.innerHTML = '<i class="fas fa-save me-2"></i>' + (options && options.confirmLabel ? options.confirmLabel : 'Tambah');
            } else if (type === 'update') {
                headerEl.style.background = 'linear-gradient(135deg, #f1c40f 0%, #d68910 100%)';
                iconWrapper.innerHTML = '<i class="fas fa-edit fs-5"></i>';
                okButton.style.background = 'linear-gradient(135deg, #f1c40f 0%, #d68910 100%)';
                okButton.innerHTML = '<i class="fas fa-save me-2"></i>' + (options && options.confirmLabel ? options.confirmLabel : 'Simpan');
            } else {
                headerEl.style.background = 'linear-gradient(135deg, #3498db 0%, #2980b9 100%)';
                iconWrapper.innerHTML = '<i class="fas fa-question-circle fs-5"></i>';
                okButton.style.background = 'linear-gradient(135deg, #3498db 0%, #2980b9 100%)';
                okButton.innerHTML = '<i class="fas fa-check me-2"></i>' + (options && options.confirmLabel ? options.confirmLabel : 'Lanjutkan');
            }

            titleEl.textContent = (options && options.title) ? options.title : 'Konfirmasi Aksi';
            subtitleEl.textContent = (options && options.subtitle) ? options.subtitle : 'Tindakan ini tidak dapat dibatalkan';

            const rawMessage = (options && options.message) ? options.message : 'Apakah Anda yakin ingin melanjutkan?';
            messageEl.innerHTML = rawMessage.replace(/\n/g, '<br>');

            const onConfirm = options && typeof options.onConfirm === 'function' ? options.onConfirm : null;

            okButton.onclick = function () {
                if (onConfirm) {
                    onConfirm();
                }
                const modal = bootstrap.Modal.getInstance(modalEl) || bootstrap.Modal.getOrCreateInstance(modalEl);
                modal.hide();
            };

            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.show();
        };

        document.addEventListener('DOMContentLoaded', function () {
            @if (session('login_success'))
                window.showNotification('success', 'Sukses', @json(session('login_success')));
            @elseif (session('success'))
                window.showNotification('success', 'Sukses', @json(session('success')));
            @endif

            @if (session('error'))
                window.showNotification('error', 'Error', @json(session('error')));
            @endif

            const logoutForm = document.getElementById('logoutForm');
            const logoutButton = document.getElementById('logoutConfirmButton');

            if (logoutForm && logoutButton) {
                logoutButton.addEventListener('click', function (event) {
                    event.preventDefault();

                    const logoutModalEl = document.getElementById('logoutModal');
                    if (logoutModalEl && typeof bootstrap !== 'undefined') {
                        const logoutModal = bootstrap.Modal.getInstance(logoutModalEl) || bootstrap.Modal.getOrCreateInstance(logoutModalEl);
                        logoutModal.hide();
                    }

                    const submitLogout = function () {
                        logoutForm.submit();
                    };

                    if (typeof window.showNotification === 'function') {
                        window.showNotification('success', 'Berhasil Logout', 'Anda telah berhasil keluar dari sistem. Mengarahkan ke halaman login...');
                        setTimeout(submitLogout, 1500);
                    } else {
                        submitLogout();
                    }
                });
            }
        });
    </script>
@endpush
