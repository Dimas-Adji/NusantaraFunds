<div class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <img src="{{ asset('php/assets/img/logo.png') }}" alt="Logo" class="logo-img animate__animated animate__zoomIn">
        <div class="brand-text animate__animated animate__fadeIn">NusantaraFunds</div>
    </div>
    <ul class="nav flex-column mt-3">
        <li class="nav-item">
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-home"></i>
                <span class="nav-link-text">Dashboard</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="#" class="nav-link">
                <i class="fas fa-user-check"></i>
                <span class="nav-link-text">User Verification</span>
            </a>
        </li>
        <li class="nav-item mt-4">
            <a href="#" class="nav-link">
                <i class="fas fa-cog"></i>
                <span class="nav-link-text">Pengaturan</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="#" class="nav-link logout-btn" data-bs-toggle="modal" data-bs-target="#logoutModal">
                <i class="fas fa-sign-out-alt"></i>
                <span class="nav-link-text">Logout</span>
            </a>
        </li>
    </ul>
</div>
