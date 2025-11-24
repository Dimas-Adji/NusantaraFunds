<div class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <img src="{{ asset('storage/logo/logo.png') }}" alt="Logo" class="logo-img animate__animated animate__zoomIn">
        <div class="brand-text animate__animated animate__fadeIn">NusantaraFunds</div>
    </div>
    <ul class="nav flex-column mt-3">
        @foreach ($navItems as $index => $item)
            @if (!isset($item['visible']) || $item['visible'])
                @php
                    $children = $item['children'] ?? [];
                    $hasChildren = is_array($children) && count($children) > 0;
                    $dropdownId = $hasChildren ? 'sidebarDropdown-' . $index : null;
                @endphp

                <li class="nav-item">
                    @if ($hasChildren)
                        <a href="#"
                           class="nav-link sidebar-dropdown-toggle {{ $item['active'] ? 'active' : '' }}"
                           data-bs-toggle="collapse"
                           data-bs-target="#{{ $dropdownId }}"
                           aria-expanded="{{ $item['active'] ? 'true' : 'false' }}">
                            <i class="{{ $item['icon'] }}"></i>
                            <span class="nav-link-text">{{ $item['label'] }}</span>
                            <i class="fas fa-chevron-down ms-auto sidebar-dropdown-icon"></i>
                        </a>
                        <div class="collapse sidebar-dropdown-menu {{ $item['active'] ? 'show' : '' }}" id="{{ $dropdownId }}">
                            <ul class="nav flex-column">
                                @foreach ($children as $child)
                                    <li class="nav-item">
                                        <a href="{{ $child['route'] }}" class="nav-link {{ !empty($child['active']) ? 'active' : '' }}">
                                            @if (!empty($child['icon'] ?? null))
                                                <i class="{{ $child['icon'] }}"></i>
                                            @endif
                                            <span class="nav-link-text">{{ $child['label'] }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @else
                        <a href="{{ $item['route'] }}" class="nav-link {{ $item['active'] ? 'active' : '' }}">
                            <i class="{{ $item['icon'] }}"></i>
                            <span class="nav-link-text">{{ $item['label'] }}</span>
                        </a>
                    @endif
                </li>
            @endif
        @endforeach
        <li class="nav-item">
            <a href="#" class="nav-link logout-btn" data-bs-toggle="modal" data-bs-target="#logoutModal">
                <i class="fas fa-sign-out-alt"></i>
                <span class="nav-link-text">Logout</span>
            </a>
        </li>
    </ul>
</div>
